<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class IpAksesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'ip_address' => '127.0.0.1',
            ],
            [
                'ip_address' => '::1',
            ],
        ];

        $this->db->table('ip_akses')->insertBatch($data);
    }
}