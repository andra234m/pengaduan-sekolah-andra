<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run()
    {
        Guru::insert([
            [
                'nik' => '10001',
                'nuptk' => 'NUPTK001',
                'nama' => 'Siti Aminah',
                'jk' => 'P',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1980-05-10',
                'nama_ibu' => 'Rina',
                'sts_pegawai' => 'PNS',
                'jenis_gtk' => 'Guru Kelas',
                'jabatan' => 'Wali Kelas',
                'jenjang' => 'SD',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '10002',
                'nuptk' => 'NUPTK002',
                'nama' => 'Ahmad Fauzi',
                'jk' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1978-02-20',
                'nama_ibu' => 'Siti',
                'sts_pegawai' => 'PNS',
                'jenis_gtk' => 'Guru Mapel',
                'jabatan' => 'Guru Mapel',
                'jenjang' => 'SMP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '10003',
                'nuptk' => 'NUPTK003',
                'nama' => 'Rina Marlina',
                'jk' => 'P',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1985-03-15',
                'nama_ibu' => 'Sri',
                'sts_pegawai' => 'PNS',
                'jenis_gtk' => 'Guru Mapel',
                'jabatan' => 'Guru Mapel',
                'jenjang' => 'SMA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
