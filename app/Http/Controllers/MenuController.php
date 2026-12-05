<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Tampilkan daftar menu beserta filter dan form tambah cepat.
     */
    public function index(Request $request): View
    {
        $query = Menu::with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->string('q')->trim().'%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        match ($request->string('sort')->toString()) {
            'price_desc' => $query->orderByDesc('price'),
            'stock_asc' => $query->orderBy('stock'),
            default => $query->orderBy('name'),
        };

        $menus = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('menus.index', compact('menus', 'categories'));
    }

    // Form tambah menu
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('menus.create', compact('categories'));
    }

    // Simpan menu baru + validasi
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255', 'unique:menus,name'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah ada.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh minus.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh minus.',
            'min_stock.required' => 'Batas stok menipis wajib diisi.',
            'min_stock.integer' => 'Batas stok menipis harus berupa angka bulat.',
            'min_stock.min' => 'Batas stok menipis tidak boleh minus.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Menu::create($validated);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    // Form edit menu
    public function edit(Menu $menu): View
    {
        $categories = Category::orderBy('name')->get();

        return view('menus.edit', compact('menu', 'categories'));
    }

    // Update menu + validasi
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255', Rule::unique('menus', 'name')->ignore($menu->id)],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah ada.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh minus.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh minus.',
            'min_stock.required' => 'Batas stok menipis wajib diisi.',
            'min_stock.integer' => 'Batas stok menipis harus berupa angka bulat.',
            'min_stock.min' => 'Batas stok menipis tidak boleh minus.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    // Hapus menu
    public function destroy(Menu $menu): RedirectResponse
    {
        try {
            $menu->delete();

            return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('menus.index')->with('error', 'Menu tidak bisa dihapus karena masih terhubung dengan data lain.');
        }
    }
}
