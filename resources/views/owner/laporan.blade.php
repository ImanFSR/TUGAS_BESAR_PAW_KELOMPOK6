@extends('layouts.app')
@section('title', 'Laporan')
@section('nav')
    @include('partials.nav-owner', ['active' => 'laporan'])
@endsection
@section('content')
<main class="container">
    <h1>Laporan <span class="hl">penjualan</span></h1>

    <form class="card toolbar" method="GET">
        <div><label for="dari">Dari tanggal</label><input id="dari" name="dari" class="input" value="01/11/2026"></div>
        <div><label for="sampai">Sampai tanggal</label><input id="sampai" name="sampai" class="input" value="17/11/2026"></div>
        <div><label for="metode">Metode</label><select id="metode" name="metode" class="input"><option>Semua</option><option>Tunai</option><option>QRIS</option></select></div>
        <button class="btn btn-primary">Tampilkan</button>
        <span style="flex-grow:1"></span>
        <a class="btn" href="{{ url('/laporan/csv') }}">Export CSV</a>
        <a class="btn" href="{{ url('/laporan/pdf') }}">Export PDF</a>
    </form>

    <div class="kpi-grid">
        <div class="card kpi sun"><div class="label">Total omzet</div><div class="val">Rp 68.900.000</div></div>
        <div class="card kpi"><div class="label">Tunai</div><div class="val">Rp 44.300.000</div></div>
        <div class="card kpi"><div class="label">QRIS</div><div class="val">Rp 24.600.000</div></div>
        <div class="card kpi"><div class="label">Jumlah transaksi</div><div class="val">1.482</div></div>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Tunai</th><th>QRIS</th><th>Total</th></tr></thead>
            <tbody>
                <tr><td><b>17 Nov 2026</b></td><td>96</td><td>Rp 2.800.000</td><td>Rp 1.450.000</td><td><b>Rp 4.250.000</b></td></tr>
                <tr><td><b>16 Nov 2026</b></td><td>110</td><td>Rp 3.100.000</td><td>Rp 1.700.000</td><td><b>Rp 4.800.000</b></td></tr>
                <tr><td><b>15 Nov 2026</b></td><td>121</td><td>Rp 3.600.000</td><td>Rp 1.900.000</td><td><b>Rp 5.500.000</b></td></tr>
                <tr><td><b>14 Nov 2026</b></td><td>88</td><td>Rp 2.500.000</td><td>Rp 1.200.000</td><td><b>Rp 3.700.000</b></td></tr>
            </tbody>
        </table>
    </div>
</main>
@endsection
