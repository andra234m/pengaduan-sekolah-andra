<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspiration;
use App\Models\Category;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $aspirations = Aspiration::with('category')->where('user_id', auth()->id())->latest()->get();
        return view('siswa.dashboard', compact('aspirations'));
    }

    public function createAspiration()
    {
        $categories = Category::all();
        return view('siswa.create_aspiration', compact('categories'));
    }

    public function storeAspiration(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        Aspiration::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Aspirasi/Pengaduan berhasil dikirim.');
    }
}
