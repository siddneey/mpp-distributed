<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveKuotaBiasaPrioritasFromKuotaInstansi extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('kuota_instansi', [
            'kuota_biasa',
            'kuota_prioritas',
        ]);
    }

    public function down()
    {
        $this->forge->addColumn('kuota_instansi', [
            'kuota_biasa' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
                'default' => 50,
            ],
            'kuota_prioritas' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
                'default' => 30,
            ],
        ]);
    }
}