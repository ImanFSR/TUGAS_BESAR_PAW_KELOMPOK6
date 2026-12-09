<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

/**
 * Fitur #9 — Dashboard owner: ringkasan omzet hari ini, varian terlaris 7 hari, stok menipis.
 * Hanya pesanan berstatus "selesai" yang dihitung sebagai omzet.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $today = now();
        $yesterday = now()->subDay();

        $omzet = $this->revenue($today);
        $omzetKemarin = $this->revenue($yesterday)['total'];

        // Persentase kenaikan/penurunan dibanding kemarin (null jika kemarin belum ada omzet).
        $selisih = $omzetKemarin > 0
            ? round(($omzet['total'] - $omzetKemarin) / $omzetKemarin * 100)
            : null;

        $rataRata = $omzet['transaksi'] > 0 ? (int) round($omzet['total'] / $omzet['transaksi']) : 0;

        // Varian terlaris 7 hari terakhir (jumlah porsi terjual dari pesanan selesai).
        $terlaris = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->where('orders.status', 'selesai')
            ->where('orders.completed_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('menus.id', 'menus.name')
            ->selectRaw('menus.name, SUM(order_items.qty) as terjual')
            ->orderByDesc('terjual')
            ->limit(6)
            ->get();
        $maks = (int) ($terlaris->max('terjual') ?? 0);

        $stokMenipis = Menu::where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $pesananAktif = Order::whereIn('status', ['pending', 'diproses'])->count();

        return view('owner.dashboard', [
            'tanggal' => $today->locale('id')->translatedFormat('l, j F Y'),
            'omzet' => $omzet,
            'selisih' => $selisih,
            'rataRata' => $rataRata,
            'terlaris' => $terlaris,
            'maks' => $maks,
            'stokMenipis' => $stokMenipis,
            'pesananAktif' => $pesananAktif,
        ]);
    }

    /** Omzet total, tunai, QRIS, dan jumlah transaksi selesai pada satu tanggal. */
    private function revenue($date): array
    {
        $row = Order::where('status', 'selesai')
            ->whereBetween('completed_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
            ->selectRaw("COALESCE(SUM(total), 0) as total,
                         COALESCE(SUM(CASE WHEN payment_method = 'tunai' THEN total ELSE 0 END), 0) as tunai,
                         COALESCE(SUM(CASE WHEN payment_method = 'qris' THEN total ELSE 0 END), 0) as qris,
                         COUNT(*) as transaksi")
            ->first();

        return [
            'total' => (int) $row->total,
            'tunai' => (int) $row->tunai,
            'qris' => (int) $row->qris,
            'transaksi' => (int) $row->transaksi,
        ];
    }
}
