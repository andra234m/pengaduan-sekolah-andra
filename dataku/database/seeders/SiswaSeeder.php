<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        Siswa::insert([
            [
                'nama' => 'Budi Santoso',
                'nis' => '12345',
                'nisn' => '67890',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2010-05-10',
                'jenjang' => 'SD',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ani Putri',
                'nis' => '12346',
                'nisn' => '67891',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2011-02-15',
                'jenjang' => 'SMP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rahmat Hidayat',
                'nis' => '12347',
                'nisn' => '67892',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2012-07-20',
                'jenjang' => 'SMA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
