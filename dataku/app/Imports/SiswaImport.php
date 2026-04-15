<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;

class SiswaImport implements ToModel
{
    public function model(array $row)
    {
        return new Siswa([
            'nama' => $row[0],
            'nis' => $row[1],
            'nisn' => $row[2],
            'tempat_lahir' => $row[3],
            'tanggal_lahir' => $row[4],
            'agama' => $row[5],
            'nik' => $row[6],
            'kelas' => $row[7],
            'ruang' => $row[8],
        ]);
    }
}
