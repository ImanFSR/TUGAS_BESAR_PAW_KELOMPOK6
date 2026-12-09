<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan {{ $dari }} s.d. {{ $sampai }}</title>
    <style>
        body{font:14px/1.5 Arial,Helvetica,sans-serif;color:#111;margin:32px}
        h1{font-size:20px;margin:0 0 4px} .sub{color:#555;margin:0 0 20px}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{border:1px solid #999;padding:8px 10px;text-align:left} th{background:#eee}
        td.n,th.n{text-align:right} tfoot td{font-weight:700;background:#f6f6f6}
        .bar{margin-bottom:16px} button{padding:8px 16px;font-size:14px;cursor:pointer}
        @media print{.bar{display:none} body{margin:12mm}}
    </style>
</head>
<body>
    <div class="bar"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
    <h1>Laporan Penjualan — Mpek-Mpek Bu Titin</h1>
    <p class="sub">
        Periode {{ \Carbon\Carbon::parse($dari)->locale('id')->translatedFormat('j F Y') }}
        s.d. {{ \Carbon\Carbon::parse($sampai)->locale('id')->translatedFormat('j F Y') }}
        · Metode: {{ $metode ? strtoupper($metode) : 'Semua' }}
        · Dicetak {{ now()->locale('id')->translatedFormat('j F Y H:i') }}
    </p>
    <table>
        <thead><tr><th>Tanggal</th><th class="n">Transaksi</th><th class="n">Tunai</th><th class="n">QRIS</th><th class="n">Total</th></tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                    <td class="n">{{ $r->transaksi }}</td>
                    <td class="n">{{ \App\Support\OrderLabel::rupiah($r->tunai) }}</td>
                    <td class="n">{{ \App\Support\OrderLabel::rupiah($r->qris) }}</td>
                    <td class="n">{{ \App\Support\OrderLabel::rupiah($r->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada transaksi selesai pada rentang ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL</td>
                <td class="n">{{ $sum['transaksi'] }}</td>
                <td class="n">{{ \App\Support\OrderLabel::rupiah($sum['tunai']) }}</td>
                <td class="n">{{ \App\Support\OrderLabel::rupiah($sum['qris']) }}</td>
                <td class="n">{{ \App\Support\OrderLabel::rupiah($sum['total']) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
