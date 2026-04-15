<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nik',
        'nuptk',
        'nama',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ibu',
        'sts_pegawai',
        'jenis_gtk',
        'jabatan',
        'jenjang',
    ];
}
