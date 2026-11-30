<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::all();

        return view('categories.categories', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.categories-entry');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        File::ensureDirectoryExists(public_path('img_categories'));
        $namaGambar = $request->file('gambar')->hashName();
        $request->file('gambar')->move(public_path('img_categories'), $namaGambar);

        Category::create([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('category.index');
    }

    public function edit(int $id_categories): View
    {
        $category = Category::findOrFail($id_categories);

        return view('categories.categories-edit', compact('category'));
    }

    public function update(Request $request, int $id_categories): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        $category = Category::findOrFail($id_categories);

        $gambarLama = null;

        if ($request->hasFile('gambar')) {
            File::ensureDirectoryExists(public_path('img_categories'));
            $namaGambar = $request->file('gambar')->hashName();
            $request->file('gambar')->move(public_path('img_categories'), $namaGambar);
            $gambarLama = $category->gambar;
            $category->gambar = $namaGambar;
        }

        $category->fill([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'],
        ])->save();

        if ($gambarLama !== null) {
            File::delete(public_path('img_categories/'.$gambarLama));
        }

        return redirect()->route('category.index');
    }

    public function delete(int $id_categories): View
    {
        $category = Category::findOrFail($id_categories);

        return view('categories.categories-hapus', compact('category'));
    }

    public function destroy(int $id_categories): RedirectResponse
    {
        $category = Category::findOrFail($id_categories);

        if ($category->transactions()->exists()) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Kategori tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $category->delete();
        File::delete(public_path('img_categories/'.$category->gambar));

        return redirect()->route('category.index');
    }
}
