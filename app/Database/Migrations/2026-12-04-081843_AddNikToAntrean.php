<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNikToAntrean extends Migration
{
    public function up()
    {
        $this->forge->addColumn('antrean', [
            'nik' => [
                'type'       => 'CHAR',
                'constraint' => 16,
                'null'       => true,
                'after'      => 'instansi_awal_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('antrean', 'nik');
    }
}