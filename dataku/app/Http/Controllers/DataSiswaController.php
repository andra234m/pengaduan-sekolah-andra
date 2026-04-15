<?php

namespace App\Http\Controllers;

use App\Imports\SiswaImport;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class DataSiswaController extends Controller
{
    // Import Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(new SiswaImport, $request->file('file'));

        return back()->with('success', 'Data siswa berhasil diimport!');
    }

    // Export Excel
    public function export()
    {
        return Excel::download(new SiswaExport, 'data_siswa.xlsx');
    }
}
