<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use RuntimeException;
use Throwable;

class KalenderApi
{
    protected CURLRequest $client;
    protected string $baseUrl;
    protected KalenderApi $kalenderApi;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) env('KALENDER_API_URL', ''),
            '/'
        );

        if ($this->baseUrl === '') {
            throw new RuntimeException(
                'URL API Kalender belum dikonfigurasi.'
            );
        }

        $this->client = service('curlrequest', [
            'baseURI' => $this->baseUrl,
            'timeout' => 10,
            'connect_timeout' => 5,
        ]);
    }

    /**
     * Mengambil data kalender dari Device 2.
     */
    public function getHariLibur(?int $tahun = null): array
    {
        $url = '/api/kalender/hari-libur';

        if ($tahun !== null) {
            $url .= '?tahun=' . $tahun;
        }

        try {
            $response = $this->client->get($url, [
                'http_errors' => false,
            ]);

            $hasil = json_decode(
                $response->getBody(),
                true
            );

            if (
                $response->getStatusCode() !== 200 ||
                !is_array($hasil) ||
                !($hasil['status'] ?? false) ||
                !is_array($hasil['data'] ?? null)
            ) {
                throw new RuntimeException(
                    'Gagal mengambil data kalender dari Device 2.'
                );
            }

            return $hasil['data'];
        } catch (Throwable $e) {
            log_message(
                'error',
                'KalenderApi::getHariLibur | ' . $e->getMessage()
            );

            throw new RuntimeException(
                'Layanan kalender tidak dapat dihubungi.',
                0,
                $e
            );
        }
    }

    /**
     * Mengubah status aktif/nonaktif hari libur di Device 2.
     */
    public function ubahStatus(int $id, int $statusAktif): array
    {
        if ($id < 1 || !in_array($statusAktif, [0, 1], true)) {
            throw new RuntimeException(
                'ID atau status hari libur tidak valid.'
            );
        }

        try {
            $response = $this->client->request(
                'PATCH',
                '/api/kalender/hari-libur/' . $id . '/status',
                [
                    'http_errors' => false,
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                    'json' => [
                        'status_aktif' => $statusAktif,
                    ],
                ]
            );

            $hasil = json_decode(
                $response->getBody(),
                true
            );

            if (
                $response->getStatusCode() !== 200 ||
                !is_array($hasil) ||
                !($hasil['status'] ?? false)
            ) {
                throw new RuntimeException(
                    $hasil['message'] ?? 'Gagal mengubah status hari libur.'
                );
            }

            return $hasil;
        } catch (Throwable $e) {
            log_message(
                'error',
                'KalenderApi::ubahStatus | ' . $e->getMessage()
            );

            throw new RuntimeException(
                'Gagal menghubungi layanan kalender untuk mengubah status.',
                0,
                $e
            );
        }
    }
}