@extends('layouts.app')
@section('title', 'Pesanan')
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => 'pesanan'])
@endsection
@section('content')
<main class="container">
    <h1>Antrean <span class="hl">pesanan</span></h1>

    <form class="toolbar" method="GET">
        <input class="input" type="search" name="q" placeholder="Cari no. invoice…" aria-label="Cari invoice">
        <select class="input" name="status" aria-label="Status"><option>Status: Semua</option><option>Pending</option><option>Diproses</option><option>Selesai</option><option>Dibatalkan</option></select>
        <select class="input" name="bayar" aria-label="Pembayaran"><option>Bayar: Semua</option><option>Tunai</option><option>QRIS</option></select>
        <select class="input" name="urut" aria-label="Urutan"><option>Urut: Terbaru</option><option>Total terbesar</option></select>
    </form>

    {{-- M3: @foreach($orders as $order) --}}
    <div class="table-wrap">
        <table>
            <thead><tr><th>Invoice</th><th>Waktu</th><th>Kanal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <tr><td><b>INV-20261117-0096</b></td><td>19:02</td><td>Online</td><td>Rp 55.000</td><td><span class="badge b-pending">Pending</span></td>
                    <td><div class="actions"><button class="btn btn-sm btn-primary">Proses</button><button class="btn btn-sm btn-danger">Batal</button></div></td></tr>
                <tr><td><b>INV-20261117-0095</b></td><td>18:58</td><td>Dine-in</td><td>Rp 40.000</td><td><span class="badge b-proses">Diproses</span></td>
                    <td><div class="actions"><button class="btn btn-sm btn-primary">Selesaikan &amp; bayar</button><button class="btn btn-sm btn-danger">Batal</button></div></td></tr>
                <tr><td><b>INV-20261117-0094</b></td><td>18:51</td><td>Takeaway</td><td>Rp 22.000</td><td><span class="badge b-selesai">Selesai</span> <span class="muted">QRIS</span></td>
                    <td><div class="actions"><button class="btn btn-sm">Cetak struk</button></div></td></tr>
                <tr><td><b>INV-20261117-0093</b></td><td>18:47</td><td>Dine-in</td><td>Rp 30.000</td><td><span class="badge b-batal">Dibatalkan</span></td><td>—</td></tr>
            </tbody>
        </table>
    </div>

    {{-- Modal "Selesaikan & bayar" (M3: tampilkan lewat Bootstrap modal / Alpine.js) --}}
    <section class="card" style="max-width:420px">
        <h2>Selesaikan &amp; bayar</h2>
        <p class="muted" style="margin:4px 0 16px">INV-20261117-0095 · Total <b>Rp 40.000</b></p>
        <div class="toolbar" style="margin-bottom:16px"><a class="chip on" href="#">Tunai</a><a class="chip" href="#">QRIS</a></div>
        <div class="field"><label for="uang">Uang diterima</label><input id="uang" class="input" value="50.000"></div>
        <div class="total"><span class="muted">Kembalian</span><b>Rp 10.000</b></div>
        <button class="btn btn-primary btn-block">Konfirmasi lunas</button>
    </section>
</main>
@endsection
