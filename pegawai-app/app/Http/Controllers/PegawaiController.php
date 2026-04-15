<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai; // Wajib import Model

class PegawaiController extends Controller
{
    // Menampilkan halaman
    public function index()
    {
        $data = Pegawai::all();
        return view('tampil-pegawai', compact('data'));
    }

    // Menyimpan data
    public function store(Request $request)
    {
        Pegawai::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan
        ]);

        return redirect('/pegawai');
    }
}