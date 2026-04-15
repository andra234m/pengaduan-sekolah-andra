<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoketTable extends Migration
{
    public function up()
    {
        \->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lokasi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nomor_loket' => ['type' => 'VARCHAR', 'constraint' => 10],
            'jenis_layanan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'status' => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif', 'istirahat'], 'default' => 'aktif'],
            'petugas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        \->forge->addKey('id', true);
        \->forge->addForeignKey('lokasi_id', 'lokasi', 'id', 'CASCADE', 'CASCADE');
        \->forge->addForeignKey('petugas_id', 'users', 'id', 'SET NULL', 'CASCADE');
        \->forge->createTable('loket');
    }

    public function down()
    {
        \->forge->dropTable('loket');
    }
}
