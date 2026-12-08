<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $password = password_hash('password123', PASSWORD_DEFAULT);

        // Tambah Role Kiosk
        $this->db->table('roles')->insert([
            'id'         => 3,
            'nama_role'  => 'Kiosk',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Data Users
        $data = [
            [
                'role_id'     => 1,
                'instansi_id' => null,
                'username'    => 'admin',
                'password'    => $password,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
                'status'      => 'Aktif',
            ],
            [
                'role_id'     => 2,
                'instansi_id' => 5,
                'username'    => 'petugas_bapenda',
                'password'    => $password,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
                'status'      => 'Aktif',
            ],
            [
                'role_id'     => 2,
                'instansi_id' => 6,
                'username'    => 'petugas_bpkd',
                'password'    => $password,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
                'status'      => 'Aktif',
            ],
            [
                'role_id'     => 3,
                'instansi_id' => null,
                'username'    => 'kiosk 1',
                'password'    => $password,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
                'status'      => 'Aktif',
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}