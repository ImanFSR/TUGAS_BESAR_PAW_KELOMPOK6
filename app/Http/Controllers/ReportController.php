<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\OrderLabel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Fitur #6 — Laporan penjualan per hari (hanya pesanan "selesai") + export CSV dan PDF (cetak).
 * Fitur #7 — filter tanggal dan metode bayar.
 */
class ReportController extends Controller
{
    /** Halaman laporan dengan filter. */
    public function index(Request $request)
    {
        [$dari, $sampai, $metode] = $this->filters($request);
        $rows = $this->rows($dari, $sampai, $metode);

        return view('reports.index', [
            'rows' => $rows,
            'sum' => $this->summary($rows),
            'dari' => $dari,
            'sampai' => $sampai,
            'metode' => $metode,
        ]);
    }

    /** Unduh CSV (pemisah titik-koma + BOM supaya langsung rapi di Excel Indonesia). */
    public function csv(Request $request): StreamedResponse
    {
        [$dari, $sampai, $metode] = $this->filters($request);
        $rows = $this->rows($dari, $sampai, $metode);
        $sum = $this->summary($rows);
        $filename = "laporan-penjualan_{$dari}_{$sampai}.csv";

        return response()->streamDownload(function () use ($rows, $sum) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Transaksi', 'Tunai', 'QRIS', 'Total'], ';');
            foreach ($rows as $r) {
                fputcsv($out, [$r->tanggal, $r->transaksi, $r->tunai, $r->qris, $r->total], ';');
            }
            fputcsv($out, ['TOTAL', $sum['transaksi'], $sum['tunai'], $sum['qris'], $sum['total']], ';');
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Halaman siap cetak; di dialog cetak browser pilih "Simpan sebagai PDF". */
    public function print(Request $request)
    {
        [$dari, $sampai, $metode] = $this->filters($request);
        $rows = $this->rows($dari, $sampai, $metode);

        return view('reports.print', [
            'rows' => $rows,
            'sum' => $this->summary($rows),
            'dari' => $dari,
            'sampai' => $sampai,
            'metode' => $metode,
        ]);
    }

    /** Validasi filter (#8). Default: 30 hari terakhir, semua metode. */
    private function filters(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'metode' => ['nullable', 'in:tunai,qris'],
        ], [
            'dari.date_format' => 'Format tanggal awal tidak valid.',
            'sampai.date_format' => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'metode.in' => 'Metode bayar tidak valid.',
        ]);

        return [
            $request->input('dari') ?: now()->subDays(29)->toDateString(),
            $request->input('sampai') ?: now()->toDateString(),
            $request->input('metode'),
        ];
    }

    /** Rekap per tanggal: jumlah transaksi, tunai, QRIS, dan total. */
    private function rows(string $dari, string $sampai, ?string $metode)
    {
        return Order::where('status', 'selesai')
            ->whereBetween('completed_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->when($metode, fn ($q) => $q->where('payment_method', $metode))
            ->selectRaw("DATE(completed_at) as tanggal,
                         COUNT(*) as transaksi,
                         SUM(CASE WHEN payment_method = 'tunai' THEN total ELSE 0 END) as tunai,
                         SUM(CASE WHEN payment_method = 'qris' THEN total ELSE 0 END) as qris,
                         SUM(total) as total")
            ->groupByRaw('DATE(completed_at)')
            ->orderByDesc('tanggal')
            ->get();
    }
    private function summary($rows): array
        {
            return [
                'transaksi' => (int) $rows->sum('transaksi'),
                'tunai' => (int) $rows->sum('tunai'),
                'qris' => (int) $rows->sum('qris'),
                'total' => (int) $rows->sum('total'),
            ];
        }
    
}
