<?php

namespace App\Controllers;

use App\Models\HariLiburModel;
use App\Libraries\KalenderApi;

class AdminHariLiburController extends BaseController
{
    protected HariLiburModel $hariLiburModel;
    protected ?KalenderApi $kalenderApi = null;

    public function __construct()
    {
        $this->hariLiburModel = new HariLiburModel();
    }

    protected function kalenderApi(): KalenderApi
    {
        return $this->kalenderApi ??= new KalenderApi();
    }

    public function halaman()
    {
        return view('admin/pengaturan_hari_libur', [
            'title'      => 'Pengaturan Hari Libur',
            'activeMenu' => 'pengaturan-hari-libur',
        ]);
    }

    /**
     * GET /admin/hari-libur
     * Menggabungkan data Node1 dan Node3.
     */
    public function index()
    {
        try {
            // Data khusus MPP dari Node1.
            $dataMpp = $this->hariLiburModel
                ->select('id, tanggal, nama, jenis, keterangan, created_at, updated_at')
                ->findAll();

            $hasilMpp = [];

            foreach ($dataMpp as $item) {
                $hasilMpp[] = [
                    'id'          => 'mpp_' . $item['id'],
                    'id_asli'     => (int) $item['id'],
                    'sumber'      => 'mpp',
                    'tanggal'     => $item['tanggal'],
                    'nama'        => $item['nama'],
                    'jenis'       => 'Khusus MPP',
                    'keterangan'  => $item['keterangan'] ?? '',
                    'status_aktif'=> 1,
                ];
            }

            // Data nasional dan cuti bersama dari Node3.
            $dataKalender = $this->kalenderApi()->getHariLibur();

            $hasilKalender = [];

            foreach ($dataKalender as $item) {
                $jenis = $item['jenis'] === 'libur_nasional'
                    ? 'Libur Nasional'
                    : 'Cuti Bersama';

                $hasilKalender[] = [
                    'id'           => 'kalender_' . $item['id_hari_libur'],
                    'id_asli'      => (int) $item['id_hari_libur'],
                    'sumber'       => 'kalender',
                    'tanggal'      => $item['tanggal'],
                    'nama'         => $item['nama_hari_libur'],
                    'jenis'        => $jenis,
                    'keterangan'   => $item['sumber_referensi'] ?? '',
                    'tahun'        => (int) $item['tahun'],
                    'status_aktif' => (int) $item['status_aktif'],
                    'tanggal_penetapan' => $item['tanggal_penetapan'],
                    'url_sumber'   => $item['url_sumber'],
                ];
            }

            $hariLibur = array_merge($hasilMpp, $hasilKalender);

            // Tanggal mendatang ditampilkan lebih dahulu.
            $hariIni = date('Y-m-d');

            usort($hariLibur, function ($a, $b) use ($hariIni) {
                $aLewat = $a['tanggal'] < $hariIni;
                $bLewat = $b['tanggal'] < $hariIni;

                if ($aLewat !== $bLewat) {
                    return $aLewat <=> $bLewat;
                }

                return strcmp($a['tanggal'], $b['tanggal']);
            });

            return $this->response->setJSON([
                'status' => true,
                'data'   => $hariLibur,
            ]);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'AdminHariLiburController::index | ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal mengambil data hari libur dari database. Periksa koneksi Node3.',
                ]);
        }
    }

    /**
     * POST /admin/hari-libur
     * Hanya untuk Libur Khusus MPP.
     */
    public function create()
    {
        $input = $this->request->getJSON(true);

        if (!is_array($input)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Format JSON tidak valid.',
            ]);
        }

        $tanggalInput = $input['tanggal'] ?? [];
        $nama = trim((string) ($input['nama'] ?? ''));
        $jenis = trim((string) ($input['jenis'] ?? ''));
        $keterangan = trim((string) ($input['keterangan'] ?? ''));

        if (is_string($tanggalInput)) {
            $tanggalInput = [$tanggalInput];
        }

        if (!is_array($tanggalInput) || empty($tanggalInput)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Pilih minimal satu tanggal hari libur.',
            ]);
        }

        // Hanya boleh menambahkan Libur Khusus MPP.
        if ($jenis !== 'Khusus MPP') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Form tambah hanya dapat digunakan untuk Libur Khusus MPP.',
            ]);
        }

        if ($nama === '' || mb_strlen($nama) > 150) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Nama hari libur wajib diisi dan maksimal 150 karakter.',
            ]);
        }

        if (mb_strlen($keterangan) > 255) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Keterangan maksimal 255 karakter.',
            ]);
        }

        $tanggalList = [];

        foreach ($tanggalInput as $tanggal) {
            if (!is_string($tanggal)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => false,
                    'message' => 'Format tanggal tidak valid.',
                ]);
            }

            $tanggal = trim($tanggal);

            if (!$this->isValidDate($tanggal)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => false,
                    'message' => 'Format salah satu tanggal tidak valid.',
                ]);
            }

            if (!in_array($tanggal, $tanggalList, true)) {
                $tanggalList[] = $tanggal;
            }
        }

        $db = $this->hariLiburModel->db;

        try {
            // Cek tanggal yang sudah ada di Node1.
            $duplikatMpp = $db->table('hari_libur')
                ->select('tanggal')
                ->whereIn('tanggal', $tanggalList)
                ->get()
                ->getResultArray();

            // Cek tanggal yang sudah ada di Node2 melalui API.
            $dataKalender = $this->kalenderApi()->getHariLibur();

            $duplikatKalender = array_filter(
                $dataKalender,
                fn($item) => in_array($item['tanggal'], $tanggalList, true)
            );

            $tanggalDuplikat = array_unique(array_merge(
                array_column($duplikatMpp, 'tanggal'),
                array_column($duplikatKalender, 'tanggal')
            ));

            if (!empty($tanggalDuplikat)) {
                $formatTanggal = array_map(
                    fn($tanggal) => date('d-m-Y', strtotime($tanggal)),
                    $tanggalDuplikat
                );

                return $this->response->setStatusCode(409)->setJSON([
                    'status'  => false,
                    'message' => 'Tanggal berikut sudah terdaftar sebagai hari libur: '
                        . implode(', ', $formatTanggal),
                ]);
            }

            $db->transBegin();

            foreach ($tanggalList as $tanggal) {
                $berhasil = $this->hariLiburModel->insert([
                    'tanggal'    => $tanggal,
                    'nama'       => $nama,
                    'jenis'      => 'Khusus MPP',
                    'keterangan' => $keterangan !== '' ? $keterangan : null,
                ]);

                if ($berhasil === false) {
                    $db->transRollback();

                    return $this->response->setStatusCode(422)->setJSON([
                        'status'  => false,
                        'message' => 'Data hari libur gagal disimpan.',
                        'errors'  => $this->hariLiburModel->errors(),
                    ]);
                }
            }

            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => false,
                    'message' => 'Gagal menyimpan seluruh data hari libur.',
                ]);
            }

            $db->transCommit();

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => true,
                'message' => count($tanggalList) . ' tanggal Libur Khusus MPP berhasil ditambahkan.',
                'jumlah'  => count($tanggalList),
            ]);

        } catch (\Throwable $e) {
            if ($db->transStatus() !== false) {
                $db->transRollback();
            }

            log_message(
                'error',
                'AdminHariLiburController::create | ' . $e->getMessage()
            );

            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Gagal menambahkan hari libur.',
            ]);
        }
    }

    /**
     * PUT /admin/hari-libur/{id}
     * Edit hanya data Node1 (mpp_ID).
     */
    public function update($id)
    {
        $idAsli = $this->ambilIdMpp($id);

        if ($idAsli === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'ID tidak valid atau data bukan Libur Khusus MPP.',
            ]);
        }

        try {
            $hariLibur = $this->hariLiburModel->find($idAsli);

            if (!$hariLibur) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => false,
                    'message' => 'Hari libur tidak ditemukan.',
                ]);
            }

            $input = $this->request->getJSON(true);

            if (!is_array($input)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => false,
                    'message' => 'Format JSON tidak valid.',
                ]);
            }

            $tanggal = trim((string) ($input['tanggal'] ?? $hariLibur['tanggal']));
            $nama = trim((string) ($input['nama'] ?? $hariLibur['nama']));
            $keterangan = trim((string) ($input['keterangan'] ?? $hariLibur['keterangan'] ?? ''));

            $pesan = $this->validasiData(
                $tanggal,
                $nama,
                'Khusus MPP',
                $keterangan
            );

            if ($pesan !== null) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => false,
                    'message' => $pesan,
                ]);
            }

            // Cek duplikat di Node1.
            $existingMpp = $this->hariLiburModel
                ->where('tanggal', $tanggal)
                ->where('id !=', $idAsli)
                ->first();

            // Cek duplikat di Node2 melalui API.
            $dataKalender = $this->kalenderApi()->getHariLibur();
            $existingKalender = false;

            foreach ($dataKalender as $item) {
                if ($item['tanggal'] === $tanggal) {
                    $existingKalender = true;
                    break;
                }
            }

            if ($existingMpp || $existingKalender) {
                return $this->response->setStatusCode(409)->setJSON([
                    'status'  => false,
                    'message' => 'Tanggal tersebut sudah terdaftar sebagai hari libur.',
                ]);
            }

            $berhasil = $this->hariLiburModel->update($idAsli, [
                'tanggal'    => $tanggal,
                'nama'       => $nama,
                'jenis'      => 'Khusus MPP',
                'keterangan' => $keterangan !== '' ? $keterangan : null,
            ]);

            if ($berhasil === false) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => false,
                    'message' => 'Data hari libur gagal diperbarui.',
                    'errors'  => $this->hariLiburModel->errors(),
                ]);
            }

            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Libur Khusus MPP berhasil diperbarui.',
            ]);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'AdminHariLiburController::update | ' . $e->getMessage()
            );

            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Gagal memperbarui hari libur.',
            ]);
        }
    }

    /**
     * DELETE /admin/hari-libur/{id}
     * Hapus hanya data Node1 (mpp_ID).
     */
    public function delete($id)
    {
        $idAsli = $this->ambilIdMpp($id);

        if ($idAsli === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Data kalender referensi tidak dapat dihapus dari halaman ini.',
            ]);
        }

        try {
            if (!$this->hariLiburModel->find($idAsli)) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => false,
                    'message' => 'Hari libur tidak ditemukan.',
                ]);
            }

            $berhasil = $this->hariLiburModel->delete($idAsli);

            if ($berhasil === false) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => false,
                    'message' => 'Hari libur gagal dihapus.',
                ]);
            }

            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Libur Khusus MPP berhasil dihapus.',
            ]);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'AdminHariLiburController::delete | ' . $e->getMessage()
            );

            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Gagal menghapus hari libur.',
            ]);
        }
    }

    /**
     * PATCH /admin/hari-libur/status/{id}
     * Mengubah status data Node3.
     */
    public function ubahStatusKalender($id)
    {
        if (
            filter_var($id, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1]
            ]) === false
        ) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'ID kalender tidak valid.',
            ]);
        }

        $input = $this->request->getJSON(true);
        $statusAktif = $input['status_aktif'] ?? null;

        if (!in_array($statusAktif, [0, 1, '0', '1'], true)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => 'Status harus Aktif atau Nonaktif.',
            ]);
        }

        try {
            $hasil = $this->kalenderApi()->ubahStatus(
                (int) $id,
                (int) $statusAktif
            );

            return $this->response->setJSON([
                'status'       => true,
                'message'      => $hasil['message'] ?? 'Status hari libur berhasil diperbarui.',
                'status_aktif' => (int) $statusAktif,
            ]);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'AdminHariLiburController::ubahStatusKalender | ' . $e->getMessage()
            );

            return $this->response->setStatusCode(502)->setJSON([
                'status'  => false,
                'message' => 'Gagal menghubungi layanan referensi kalender.',
            ]);
        }
    }

    protected function ambilIdMpp($id): ?int
    {
        if (!is_string($id) || !preg_match('/^mpp_([1-9][0-9]*)$/', $id, $cocok)) {
            return null;
        }

        return (int) $cocok[1];
    }

    protected function validasiData(
        string $tanggal,
        string $nama,
        string $jenis,
        string $keterangan
    ): ?string {
        if ($tanggal === '' || !$this->isValidDate($tanggal)) {
            return 'Format tanggal harus YYYY-MM-DD dan merupakan tanggal yang valid.';
        }

        if ($nama === '') {
            return 'Nama hari libur wajib diisi.';
        }

        if (mb_strlen($nama) > 150) {
            return 'Nama hari libur maksimal 150 karakter.';
        }

        if ($jenis !== 'Khusus MPP') {
            return 'Jenis hari libur tidak valid.';
        }

        if (mb_strlen($keterangan) > 255) {
            return 'Keterangan maksimal 255 karakter.';
        }

        return null;
    }

    protected function isValidDate(string $tanggal): bool
    {
        $tanggalObj = \DateTime::createFromFormat('!Y-m-d', $tanggal);

        return $tanggalObj !== false
            && $tanggalObj->format('Y-m-d') === $tanggal;
    }
}