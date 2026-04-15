<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspiration;
use App\Models\Category;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Aspiration::with(['user', 'category'])->latest();

        // Filters
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }
        if ($request->filled('siswa')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->siswa . '%');
            });
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $aspirations = $query->paginate(10);
        $categories = Category::all();

        return view('admin.dashboard', compact('aspirations', 'categories'));
    }

    public function showAspiration(Aspiration $aspiration)
    {
        return view('admin.aspiration_show', compact('aspiration'));
    }

    public function updateAspiration(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed',
            'feedback' => 'nullable|string'
        ]);

        $aspiration->update($request->only('status', 'feedback'));

        return redirect()->route('admin.dashboard')->with('success', 'Aspirasi berhasil diupdate.');
    }

    // Category CRUD
    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Category::create($request->only('name'));
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update($request->only('name'));
        return back()->with('success', 'Kategori diupdate.');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}
