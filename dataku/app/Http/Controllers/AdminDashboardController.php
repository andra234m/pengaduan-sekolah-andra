<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalSiswa' => Siswa::count(),
            'totalGuru' => Guru::count(),

            'sd'  => Siswa::where('jenjang','SD')->count(),
            'smp' => Siswa::where('jenjang','SMP')->count(),
            'sma' => Siswa::where('jenjang','SMA')->count(),
        ]);
    }
}
