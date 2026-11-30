<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WelcomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->orderBy('nama')->get();

        return view('welcome', compact('categories'));
    }

    public function createTransaction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_categories' => ['required', 'integer', Rule::exists('categories', 'id_categories')],
            'detail-nama' => ['required', 'string', 'max:50'],
            'detail-nomor' => ['required', 'string', 'max:15'],
            'detail-alamat' => ['required', 'string', 'max:5000'],
        ]);

        $category = Category::findOrFail($validated['id_categories']);

        Transaction::create([
            'nama' => $validated['detail-nama'],
            'nomorhp' => $validated['detail-nomor'],
            'alamat' => $validated['detail-alamat'],
            'category_id' => $category->id_categories,
            'harga' => $category->harga,
            'status' => 'pending',
        ]);

        return redirect()->route('home')->with('success', 'Transaksi berhasil disimpan.');
    }
}
