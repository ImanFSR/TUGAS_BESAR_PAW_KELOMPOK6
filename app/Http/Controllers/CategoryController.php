<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Fitur #3 — CRUD master Kategori (khusus owner). */
class CategoryController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.unique' => 'Nama kategori sudah ada.',
        'name.max' => 'Nama kategori maksimal 255 karakter.',
        'description.max' => 'Deskripsi maksimal 255 karakter.',
    ];

    public function index()
    {
        $categories = Category::withCount('menus')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], self::MESSAGES);

        Category::create($data);

        return redirect()->route('categories.index')->with('success', "Kategori \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ], self::MESSAGES);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->menus()->count();

        // Kategori yang masih dipakai menu tidak boleh dihapus.
        if ($count > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" masih dipakai {$count} menu, tidak bisa dihapus.");
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
