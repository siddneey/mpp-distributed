<?php

namespace App\Controllers;

use App\Services\WilayahApiService;
use CodeIgniter\Controller;
use Throwable;

class AdminProfilPetugasController extends Controller
{
    private function jsonError(string $message, int $status = 400)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'status' => false,
                'message' => $message,
                'csrfHash' => csrf_hash(),
            ]);
    }

    private function jsonSuccess(array $data = [], string $message = 'Berhasil.')
    {
        return $this->response->setJSON([
            'status' => true,
            'message' => $message,
            'data' => $data,
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function validasiAkunPetugas(int $idPetugas): ?array
    {
        if ($idPetugas < 1) {
            return null;
        }

        return db_connect()->table('users')
            ->select('id, username, role_id')
            ->where('id', $idPetugas)
            ->where('role_id', 2)
            ->get()
            ->getRowArray();
    }

    /**
     * GET /admin/profil-petugas/{id}
     * Profil diambil dari database Node 1.
     */
    public function show(int $idPetugas)
    {
        try {
            $akun = $this->validasiAkunPetugas($idPetugas);

            if (!$akun) {
                return $this->jsonError('Akun petugas tidak ditemukan.', 404);
            }

            $profil = db_connect()->table('profil_petugas')
                ->where('id_petugas', $idPetugas)
                ->get()
                ->getRowArray();

            $lengkap = $profil !== null
                && !empty($profil['nama_lengkap'])
                && !empty($profil['alamat'])
                && !empty($profil['id_provinsi'])
                && !empty($profil['id_kabupaten_kota'])
                && !empty($profil['id_kecamatan'])
                && !empty($profil['id_kelurahan_desa']);

            return $this->jsonSuccess([
                'akun' => $akun,
                'profil' => $profil,
                'lengkap' => $lengkap,
            ]);
        } catch (Throwable $e) {
            log_message('error', '[ProfilPetugas:show] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError(
                'Gagal mengambil profil petugas dari Node 1.',
                500
            );
        }
    }

    /**
     * GET /admin/wilayah/provinsi
     * Referensi wilayah diperoleh dari API Node 2.
     */
    public function provinsi()
    {
        try {
            $data = (new WilayahApiService())->getProvinsi();

            return $this->jsonSuccess($data);
        } catch (Throwable $e) {
            log_message('error', '[Wilayah:provinsi] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError('Gagal mengambil provinsi dari API Node 2.', 503);
        }
    }

    public function kabupatenKota(int $idProvinsi)
    {
        try {
            $data = (new WilayahApiService())->getKabupatenKota($idProvinsi);

            return $this->jsonSuccess($data);
        } catch (Throwable $e) {
            log_message('error', '[Wilayah:kabupatenKota] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError('Gagal mengambil kabupaten/kota dari API Node 2.', 503);
        }
    }

    public function kecamatan(int $idKabupatenKota)
    {
        try {
            $data = (new WilayahApiService())->getKecamatan($idKabupatenKota);

            return $this->jsonSuccess($data);
        } catch (Throwable $e) {
            log_message('error', '[Wilayah:kecamatan] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError('Gagal mengambil kecamatan dari API Node 2.', 503);
        }
    }

    public function kelurahanDesa(int $idKecamatan)
    {
        try {
            $data = (new WilayahApiService())->getKelurahanDesa($idKecamatan);

            return $this->jsonSuccess($data);
        } catch (Throwable $e) {
            log_message('error', '[Wilayah:kelurahanDesa] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError('Gagal mengambil kelurahan/desa dari API Node 2.', 503);
        }
    }

    /**
     * POST /admin/profil-petugas/{id}
     * Profil disimpan di database Node 1.
     */
    public function save(int $idPetugas)
    {
        $akun = $this->validasiAkunPetugas($idPetugas);

        if (!$akun) {
            return $this->jsonError('Akun petugas tidak ditemukan di Node 1.', 404);
        }

        $input = $this->request->getJSON(true);

        if (!is_array($input)) {
            return $this->jsonError('Format data yang dikirim tidak valid.');
        }

        $namaLengkap = trim((string) ($input['nama_lengkap'] ?? ''));
        $alamat = trim((string) ($input['alamat'] ?? ''));
        $idProvinsi = (int) ($input['id_provinsi'] ?? 0);
        $idKabupatenKota = (int) ($input['id_kabupaten_kota'] ?? 0);
        $idKecamatan = (int) ($input['id_kecamatan'] ?? 0);
        $idKelurahanDesa = (int) ($input['id_kelurahan_desa'] ?? 0);

        if ($namaLengkap === '' || mb_strlen($namaLengkap) > 150) {
            return $this->jsonError('Nama lengkap wajib diisi (maksimal 150 karakter).');
        }

        if ($alamat === '') {
            return $this->jsonError('Alamat wajib diisi.');
        }

        if (
            $idProvinsi < 1 || $idKabupatenKota < 1 ||
            $idKecamatan < 1 || $idKelurahanDesa < 1
        ) {
            return $this->jsonError('Silakan pilih wilayah sampai kelurahan/desa.');
        }

        try {
            $wilayah = new WilayahApiService();

            $provinsi = $wilayah->getProvinsi();
            $kabupaten = $wilayah->getKabupatenKota($idProvinsi);
            $kecamatan = $wilayah->getKecamatan($idKabupatenKota);
            $kelurahan = $wilayah->getKelurahanDesa($idKecamatan);

            $validProvinsi = false;
            foreach ($provinsi as $item) {
                if ((int) ($item['id_provinsi'] ?? 0) === $idProvinsi) {
                    $validProvinsi = true;
                    break;
                }
            }

            $validKabupaten = false;
            foreach ($kabupaten as $item) {
                if ((int) ($item['id_kabupaten_kota'] ?? 0) === $idKabupatenKota) {
                    $validKabupaten = true;
                    break;
                }
            }

            $validKecamatan = false;
            foreach ($kecamatan as $item) {
                if ((int) ($item['id_kecamatan'] ?? 0) === $idKecamatan) {
                    $validKecamatan = true;
                    break;
                }
            }

            $validKelurahan = false;
            foreach ($kelurahan as $item) {
                if ((int) ($item['id_kelurahan_desa'] ?? 0) === $idKelurahanDesa) {
                    $validKelurahan = true;
                    break;
                }
            }

            if (!$validProvinsi || !$validKabupaten || !$validKecamatan || !$validKelurahan) {
                return $this->jsonError(
                    'Kombinasi wilayah tidak valid. Pilih ulang wilayah secara berurutan.'
                );
            }

            $db = db_connect();

            $payload = [
                'id_petugas' => $idPetugas,
                'nama_lengkap' => $namaLengkap,
                'alamat' => $alamat,
                'id_provinsi' => $idProvinsi,
                'id_kabupaten_kota' => $idKabupatenKota,
                'id_kecamatan' => $idKecamatan,
                'id_kelurahan_desa' => $idKelurahanDesa,
            ];

            $existing = $db->table('profil_petugas')
                ->where('id_petugas', $idPetugas)
                ->get()
                ->getRowArray();

            if ($existing) {
                $db->table('profil_petugas')
                    ->where('id_petugas', $idPetugas)
                    ->update($payload);

                return $this->jsonSuccess([], 'Profil petugas berhasil diperbarui.');
            }

            $db->table('profil_petugas')->insert($payload);

            return $this->jsonSuccess([], 'Profil petugas berhasil ditambahkan.');
        } catch (Throwable $e) {
            log_message('error', '[ProfilPetugas:save] {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->jsonError(
                'Gagal menyimpan profil atau mengakses API wilayah Node 2.',
                503
            );
        }
    }
}