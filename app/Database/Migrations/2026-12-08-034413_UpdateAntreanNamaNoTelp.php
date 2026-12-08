<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateAntreanNamaNoTelp extends Migration
{
    public function up()
    {
        // Hapus kolom NIK yang sebelumnya tidak jadi digunakan
        $this->forge->dropColumn('antrean', 'nik');

        // Tambahkan kolom nama dan nomor telepon
        $this->forge->addColumn('antrean', [
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'instansi_awal_id',
            ],
            'no_telp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'nama',
            ],
        ]);
    }

    public function down()
    {
        // Hapus kolom nama dan nomor telepon
        $this->forge->dropColumn('antrean', ['nama', 'no_telp']);

        // Kembalikan kolom NIK
        $this->forge->addColumn('antrean', [
            'nik' => [
                'type'       => 'CHAR',
                'constraint' => 16,
                'null'       => true,
                'after'      => 'instansi_awal_id',
            ],
        ]);
    }
}