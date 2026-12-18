<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Fitur #4 (alur transaksi) — layar kasir: pilih menu lalu simpan pesanan.
 * Perhitungan total dan pemotongan stok dilakukan di OrderService (fitur #5).
 */
class PosController extends Controller
{
    /** Halaman kasir: menu aktif beserta stok saat ini. */
    public function index()
    {
        $menus = Menu::where('is_active', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $categories = Category::whereIn('id', $menus->pluck('category_id')->unique())
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('staf.pos', compact('menus', 'categories'));
    }

    /** Simpan pesanan baru (status awal: pending). */
    public function store(Request $request, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'channel' => ['required', Rule::in(Order::CHANNELS)],
            'note' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'customer_name.max' => 'Nama pemesan maksimal 100 karakter.',
            'channel.required' => 'Kanal pesanan wajib dipilih.',
            'channel.in' => 'Kanal pesanan tidak valid.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.min' => 'Pilih minimal satu menu.',
            'items.*.menu_id.distinct' => 'Menu yang sama tidak boleh muncul dua kali.',
            'items.*.menu_id.exists' => 'Menu tidak ditemukan.',
            'items.*.qty.min' => 'Jumlah minimal 1.',
            'items.*.qty.max' => 'Jumlah maksimal 999.',
        ]);

        $items = array_map(fn ($row) => [
            'menu_id' => (int) $row['menu_id'],
            'qty' => (int) $row['qty'],
        ], array_values($data['items']));

        $customerName = isset($data['customer_name']) ? trim($data['customer_name']) : null;

        $order = $orders->create(
            $request->user()->id,
            $data['channel'],
            $items,
            $data['note'] ?? null,
            $customerName !== '' ? $customerName : null,
        );

        return redirect()
            ->route('orders.index')
            ->with('status', "Pesanan {$order->invoice_no} tersimpan (Pending).");
    }
}
