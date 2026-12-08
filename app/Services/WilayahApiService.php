<?php

namespace App\Services;

use Config\Services;
use RuntimeException;

class WilayahApiService
{
    private function request(string $endpoint): array
    {
        $baseUrl = rtrim((string) env('WILAYAH_API_URL'), '/');

        if ($baseUrl === '') {
            throw new RuntimeException('URL API Wilayah belum dikonfigurasi.');
        }

        $client = Services::curlrequest();

        $response = $client->get($baseUrl . $endpoint, [
            'timeout' => 15,
            'connect_timeout' => 5,
            'http_errors' => false,
        ]);

        $statusCode = $response->getStatusCode();

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new RuntimeException(
                'API Wilayah mengembalikan HTTP ' . $statusCode
            );
        }

        $result = json_decode($response->getBody(), true);

        if (!is_array($result) || !($result['status'] ?? false)) {
            throw new RuntimeException('Respons API Wilayah tidak valid.');
        }

        return $result['data'] ?? [];
    }

    public function getProvinsi(): array
    {
        return $this->request('/api/provinsi');
    }

    public function getKabupatenKota($idProvinsi): array
    {
        return $this->request('/api/kabupaten-kota/' . (int) $idProvinsi);
    }

    public function getKecamatan($idKabupatenKota): array
    {
        return $this->request('/api/kecamatan/' . (int) $idKabupatenKota);
    }

    public function getKelurahanDesa($idKecamatan): array
    {
        return $this->request('/api/kelurahan-desa/' . (int) $idKecamatan);
    }
}