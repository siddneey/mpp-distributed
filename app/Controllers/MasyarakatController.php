<?php

namespace App\Controllers;

use App\Services\AntreanService;
use App\Libraries\KalenderApi;
use DateTimeImmutable;
use InvalidArgumentException;
use Throwable;

class MasyarakatController extends BaseController
{
    protected AntreanService $antreanService;
    protected ?KalenderApi $kalenderApi = null;

    public function __construct()
    {
        $this->antreanService = new AntreanService();
    }

    public function kiosk()
    {
        return view('masyarakat/kiosk');
    }

    public function instansi()
    {
        try {
            $instansi = db_connect()->table('instansi')
                // Semua instansi dikirim (termasuk yang nonaktif) supaya kiosk
                // bisa menampilkannya abu-abu dan tidak bisa dipilih.
                ->select('id, grup_id, nama_instansi, logo, status')
                ->orderBy('nama_instansi', 'ASC')
                ->get()->getResultArray();

            return $this->response->setJSON([
                'status' => true,
                'data' => $instansi,
            ]);
        } catch (Throwable $e) {
            log_message('error', 'MasyarakatController::instansi | ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Gagal mengambil daftar instansi.',
            ]);
        }
    }

    /** GET /masyarakat/kuota/{instansiId}?tanggal=YYYY-MM-DD */
    public function kuota($instansiId)
    {
        $id = filter_var($instansiId, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Instansi tidak valid.',
            ]);
        }

        $tanggal = trim((string) $this->request->getGet('tanggal'));
        $tanggal = $tanggal !== '' ? $tanggal : date('Y-m-d');
        if (!$this->isValidDate($tanggal)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Format tanggal harus YYYY-MM-DD.',
            ]);
        }

        $hariIni = date('Y-m-d');
        $batasAkhir = (new DateTimeImmutable($hariIni))->modify('+7 days')->format('Y-m-d');
        if ($tanggal < $hariIni || $tanggal > $batasAkhir) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Tanggal harus hari ini sampai maksimal 7 hari ke depan.',
            ]);
        }

        try {
            $db = db_connect();
            $instansi = $db->table('instansi')
                ->select('id, nama_instansi, logo, status')
                ->where('id', $id)
                ->get()
                ->getRowArray();

            if (!$instansi) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => false,
                    'message' => 'Instansi tidak ditemukan.',
                ]);
            }

            if ($instansi['status'] !== 'Aktif') {
                return $this->response->setStatusCode(409)->setJSON([
                    'status' => false,
                    'message' => 'Instansi sedang nonaktif.',
                    'bisa_ambil' => false,
                ]);
            }

            $booking = $tanggal > $hariIni;
            $kategori = $booking ? 'BOOKING' : 'HARI_INI';
            $pengaturan = $this->antreanService->getKuotaInstansi((int) $id, $tanggal);
            $terpakai = $this->antreanService->getJumlahAntreanPerKategori((int) $id, $kategori, $tanggal);
            $batas = (int) ($booking ? $pengaturan['kuota_booking'] : $pengaturan['kuota_layanan']);
            $tersisa = max(0, $batas - $terpakai);

            $tanggalObj = new DateTimeImmutable($tanggal);
            // 1. Cek akhir pekan
            $akhirPekan = (int) $tanggalObj->format('N') >= 6;

            // 2. Cek hari libur khusus MPP dari database lokal
            $liburMpp = $db->table('hari_libur')
                ->where('tanggal', $tanggal)
                ->countAllResults() > 0;

            // 3. Cek libur nasional dan cuti bersama dari Device 2
            $tahun = (int) $tanggalObj->format('Y');
            $dataKalender = $this->kalenderApi()->getHariLibur($tahun);

            $liburKalender = false;

            foreach ($dataKalender as $libur) {
                if (
                    ($libur['tanggal'] ?? null) === $tanggal &&
                    (int) ($libur['status_aktif'] ?? 0) === 1
                ) {
                    $liburKalender = true;
                    break;
                }
            }

            // 4. Cek jam pengambilan antrean
            $jamBuka = $booking || (
                date('H:i:s') >= '08:00:00' &&
                date('H:i:s') <= '15:00:00'
            );

            // 5. Tentukan apakah antrean bisa diambil
            $bisaAmbil = $instansi['status'] === 'Aktif'
                && $tersisa > 0
                && !$akhirPekan
                && !$liburMpp
                && !$liburKalender
                && $jamBuka;

            return $this->response->setJSON([
                'status' => true,
                'data' => [
                    'instansi_id' => (int) $id,
                    'instansi' => $instansi['nama_instansi'],
                    'logo' => $instansi['logo'] ?? null,
                    'tanggal' => $tanggal,
                    'kategori' => $kategori,
                    'status_instansi' => $instansi['status'],
                    'kuota_aktif' => $batas,
                    'terpakai' => $terpakai,
                    'tersisa' => $tersisa,
                    'bisa_ambil' => $bisaAmbil,
                    'kuota_layanan' => (int) $pengaturan['kuota_layanan'],
                    'kuota_booking' => (int) $pengaturan['kuota_booking'],
                ],
            ]);
        } catch (Throwable $e) {
            log_message('error', 'MasyarakatController::kuota | ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Gagal mengambil data kuota.',
            ]);
        }
    }

    /** POST /masyarakat/antrean */
    public function ambilAntrean()
    {
        $input = $this->request->getJSON(true);
        if (!is_array($input)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Request JSON tidak valid.',
            ]);
        }

        $tanggal = trim((string) ($input['tanggal_antrean'] ?? ''));
        $id = filter_var($input['instansi_id'] ?? null, FILTER_VALIDATE_INT);
        $jenis = strtoupper(trim((string) ($input['jenis_antrean'] ?? '')));
        $nama = trim((string) ($input['nama'] ?? ''));
        $noTelp = trim((string) ($input['no_telp'] ?? ''));

        if (!$this->isValidDate($tanggal)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Tanggal antrean harus berformat YYYY-MM-DD.',
            ]);
        }

        if ($id === false || $id < 1) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Instansi wajib dipilih.',
            ]);
        }

        if (!in_array($jenis, ['BIASA', 'PRIORITAS'], true)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Jenis antrean harus BIASA atau PRIORITAS.',
            ]);
        }

        // Validasi nama pemohon
        if ($nama === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Nama lengkap wajib diisi.',
            ]);
        }

        if (mb_strlen($nama) > 100) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Nama lengkap maksimal 100 karakter.',
            ]);
        }

        // Validasi nomor telepon
        if (!preg_match('/^\+?[0-9\s()-]+$/', $noTelp)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Format nomor telepon tidak valid.',
            ]);
        }

        $jumlahDigit = strlen(preg_replace('/\D/', '', $noTelp));

        if ($jumlahDigit < 10 || $jumlahDigit > 15) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Nomor telepon harus terdiri dari 10 sampai 15 digit.',
            ]);
        }

        try {
            $hasil = $this->antreanService->ambilAntrean(
                (int) $id,
                $jenis,
                $tanggal,
                $nama,
                $noTelp
            );
            
            return $this->response
                ->setStatusCode(($hasil['status'] ?? false) ? 201 : 409)
                ->setJSON($hasil);
        } catch (InvalidArgumentException $e) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        } catch (\RuntimeException $e) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        } catch (Throwable $e) {
            log_message('error', 'MasyarakatController::ambilAntrean | ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Gagal memproses pengambilan antrean.',
            ]);
        }
    }

    /** GET /masyarakat/hari-libur */
    public function hariLibur()
    {
        $hariIni = date('Y-m-d');
        $tanggalAkhir = (new DateTimeImmutable($hariIni))
            ->modify('+7 days')
            ->format('Y-m-d');

        try {
            // 1. Ambil hari libur khusus MPP dari database lokal
            $hariLiburMpp = db_connect()->table('hari_libur')
                ->select('tanggal, nama, jenis, keterangan')
                ->where('tanggal >=', $hariIni)
                ->where('tanggal <=', $tanggalAkhir)
                ->get()
                ->getResultArray();

            // 2. Ambil kalender nasional dari Device 2
            $tahun = (int) date('Y');
            $dataKalender = $this->kalenderApi()->getHariLibur($tahun);

            $hariLiburNasional = [];

            foreach ($dataKalender as $libur) {
                $tanggal = $libur['tanggal'] ?? null;

                // Hanya tampilkan libur yang aktif dan berada dalam rentang tanggal
                if (
                    !$tanggal ||
                    $tanggal < $hariIni ||
                    $tanggal > $tanggalAkhir ||
                    (int) ($libur['status_aktif'] ?? 0) !== 1
                ) {
                    continue;
                }

                $hariLiburNasional[] = [
                    'tanggal' => $tanggal,
                    'nama' => $libur['nama_hari_libur'] ?? 'Hari Libur',
                    'jenis' => $libur['jenis'] ?? null,
                    'keterangan' => $libur['sumber_referensi'] ?? null,
                ];
            }

            // 3. Gabungkan data lokal MPP dan kalender nasional
            $hariLibur = array_merge(
                $hariLiburMpp,
                $hariLiburNasional
            );

            // 4. Tambahkan akhir pekan (Sabtu dan Minggu)
            $tanggalObj = new DateTimeImmutable($hariIni);

            while ($tanggalObj->format('Y-m-d') <= $tanggalAkhir) {
                $nomorHari = (int) $tanggalObj->format('N');

                if ($nomorHari >= 6) {
                    $hariLibur[] = [
                        'tanggal' => $tanggalObj->format('Y-m-d'),
                        'nama' => $nomorHari === 6 ? 'Hari Sabtu' : 'Hari Minggu',
                        'jenis' => 'akhir_pekan',
                        'keterangan' => 'Akhir pekan',
                    ];
                }

                $tanggalObj = $tanggalObj->modify('+1 day');
            }

            // 5. Urutkan berdasarkan tanggal
            usort($hariLibur, function ($a, $b) {
                return strcmp($a['tanggal'], $b['tanggal']);
            });

            return $this->response->setJSON([
                'status' => true,
                'data' => $hariLibur,
            ]);
            
        } catch (Throwable $e) {
            log_message('error', 'MasyarakatController::hariLibur | ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Gagal mengambil data hari libur.',
            ]);
        }
    }

    protected function isValidDate(string $tanggal): bool
    {
        $obj = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        $errors = DateTimeImmutable::getLastErrors();
        return $obj !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $obj->format('Y-m-d') === $tanggal;
    }

    protected function kalenderApi(): KalenderApi
    {
        return $this->kalenderApi ??= new KalenderApi();
    }

}