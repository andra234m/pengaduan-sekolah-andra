<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalSiswa' => Siswa::count(),
            'totalGuru' => Guru::count(),

            // data grafik
            'sd'  => Siswa::where('jenjang','SD')->count(),
            'smp' => Siswa::where('jenjang','SMP')->count(),
            'sma' => Siswa::where('jenjang','SMA')->count(),
        ]);
    }
}
