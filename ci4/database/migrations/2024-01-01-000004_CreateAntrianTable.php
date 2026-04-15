<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAntrianTable extends Migration
{
    public function up()
    {
        \->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lokasi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'loket_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'nomor_antrian' => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_pengambil' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'jenis_layanan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'status' => ['type' => 'ENUM', 'constraint' => ['menunggu', 'dipanggil', 'dilayani', 'selesai', 'lewat'], 'default' => 'menunggu'],
            'waktu_ambil' => ['type' => 'DATETIME', 'null' => true],
            'waktu_panggil' => ['type' => 'DATETIME', 'null' => true],
            'waktu_selesai' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        \->forge->addKey('id', true);
        \->forge->addForeignKey('lokasi_id', 'lokasi', 'id', 'CASCADE', 'CASCADE');
        \->forge->addForeignKey('loket_id', 'loket', 'id', 'SET NULL', 'CASCADE');
        \->forge->createTable('antrian');
    }

    public function down()
    {
        \->forge->dropTable('antrian');
    }
}
