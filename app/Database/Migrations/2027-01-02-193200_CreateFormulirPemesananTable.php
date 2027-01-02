<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFormulirPemesananTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_lengkap' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'alamat_lengkap' => [
                'type' => 'TEXT',
            ],
            'nomor_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 254,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'pukul_pengambilan' => [
                'type' => 'TIME',
            ],
            'tujuan_destinasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'jaminan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'durasi_sewa' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'jumlah_unit' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'syarat_disetujui' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('formulir_pemesanan', true);
    }

    public function down()
    {
        $this->forge->dropTable('formulir_pemesanan', true);
    }
}
