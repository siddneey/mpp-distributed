<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;
use Config\Services;
use Throwable;

class TestDistributedDatabase extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:test-distributed';
    protected $description = 'Menguji koneksi database lokal dan API pada seluruh node sistem MPP.';

    public function run(array $params)
    {
        // URL API Node 2 dan Node 3
        $apiNodes = [
            'Node 2 - API Referensi Wilayah' =>
                rtrim(env('WILAYAH_API_URL', ''), '/') . '/api/provinsi',

            'Node 3 - API Referensi Kalender' =>
                rtrim(env('KALENDER_API_URL', ''), '/') . '/api/kalender/hari-libur?tahun=2026',
        ];

        CLI::write('========================================', 'yellow');
        CLI::write('   TEST KONEKSI DISTRIBUTED SYSTEM', 'yellow');
        CLI::write('========================================', 'yellow');
        CLI::newLine();

        $berhasil = 0;
        $gagal = 0;

        // ==========================================
        // NODE 1 - DATABASE LOKAL
        // ==========================================
        CLI::write('Menguji Node 1 - Database Utama MPP...', 'white');

        try {
            $db = Database::connect('default');
            $db->query('SELECT 1 AS connection_test');

            CLI::write('  [BERHASIL] Database lokal dapat diakses.', 'green');
            $berhasil++;
        } catch (Throwable $e) {
            CLI::write('  [GAGAL] ' . $e->getMessage(), 'red');
            $gagal++;
        }

        CLI::newLine();

        // ==========================================
        // NODE 2 DAN NODE 3 - REST API
        // ==========================================
        $client = Services::curlrequest([
            'timeout'         => 10,
            'connect_timeout' => 5,
        ]);

        foreach ($apiNodes as $label => $url) {
            CLI::write("Menguji {$label}...", 'white');

            if (empty($url)) {
                CLI::write('  [GAGAL] URL API belum dikonfigurasi di .env.', 'red');
                $gagal++;
                continue;
            }

            try {
                $response = $client->get($url, [
                    'http_errors' => false,
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                ]);

                $statusCode = $response->getStatusCode();
                $body = json_decode($response->getBody(), true);

                if (
                    $statusCode === 200 &&
                    is_array($body) &&
                    ($body['status'] ?? false) === true
                ) {
                    CLI::write("  [BERHASIL] API merespons HTTP {$statusCode}.", 'green');
                    $berhasil++;
                } else {
                    CLI::write("  [GAGAL] API merespons HTTP {$statusCode}.", 'red');

                    if (isset($body['message'])) {
                        CLI::write('  Pesan: ' . $body['message'], 'yellow');
                    }

                    $gagal++;
                }
            } catch (Throwable $e) {
                CLI::write('  [GAGAL] ' . $e->getMessage(), 'red');
                $gagal++;
            }
        }

        // ==========================================
        // HASIL AKHIR
        // ==========================================
        CLI::newLine();
        CLI::write('========================================', 'yellow');
        CLI::write("BERHASIL : {$berhasil}", 'green');
        CLI::write("GAGAL    : {$gagal}", $gagal > 0 ? 'red' : 'green');
        CLI::write('========================================', 'yellow');

        if ($gagal > 0) {
            CLI::error('Terdapat koneksi database atau API yang gagal diuji.');
        } else {
            CLI::write('Seluruh koneksi distributed system berhasil diuji!', 'green');
        }
    }
}