<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa'; // 👈 Fix nama tabel

    protected $fillable = [
        'nama', 'nis', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenjang'
    ];
}
