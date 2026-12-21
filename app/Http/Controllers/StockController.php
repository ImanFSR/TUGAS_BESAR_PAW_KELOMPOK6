<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\StockLog;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Stok Harian — kasir/owner memperbarui stok semua menu setiap pagi (atau koreksi),
 * dan setiap perubahan tercatat di tabel stock_logs (siapa, kapan, berapa).
 */
class StockController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->where('is_active', true)->orderBy('name')->get();
        $logs = StockLog::with(['menu', 'user'])->latest('id')->limit(20)->get();

        return view('stock.index', compact('menus', 'logs'));
    }

    public function update(Request $request, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['stok_harian', 'koreksi'])],
            'note' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'array'],
            'stock.*' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ], [
            'type.in' => 'Jenis perubahan tidak valid.',
            'note.max' => 'Catatan maksimal 255 karakter.',
            'stock.*.integer' => 'Stok harus berupa angka bulat.',
            'stock.*.min' => 'Stok tidak boleh minus.',
            'stock.*.max' => 'Stok terlalu besar (maksimal 99.999).',
        ]);

        $menus = Menu::where('is_active', true)->whereIn('id', array_keys($data['stock']))->get()->keyBy('id');
        $changed = 0;

        // Hanya menu yang angkanya berbeda dari stok sekarang yang diproses.
        foreach ($data['stock'] as $menuId => $newStock) {
            $menu = $menus->get($menuId);
            if (! $menu || $newStock === null || (int) $newStock === $menu->stock) {
                continue;
            }

            $orders->adjustStock($menu, (int) $newStock, $request->user()->id, $data['type'], $data['note'] ?? null);
            $changed++;
        }

        return redirect()->route('stock.index')->with(
            'status',
            $changed > 0 ? "Stok {$changed} menu berhasil diperbarui." : 'Tidak ada perubahan stok.'
        );
    }
}
