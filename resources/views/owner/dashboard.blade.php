@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav')
    @include('partials.nav-owner', ['active' => 'dashboard'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Dashboard <span class="hl">hari ini</span></h1>
        <span class="chip">Selasa, 17 November 2026</span>
    </div>

    {{-- M3: ganti angka statis dengan variabel dari DashboardController --}}
    <div class="kpi-grid">
        <div class="card kpi sun"><div class="label">Omzet hari ini</div><div class="val">Rp 4.250.000</div><div class="hint">85% dari target Rp 5.000.000</div></div>
        <div class="card kpi"><div class="label">Tunai</div><div class="val">Rp 2.800.000</div><div class="hint">66% dari omzet</div></div>
        <div class="card kpi"><div class="label">QRIS</div><div class="val">Rp 1.450.000</div><div class="hint">34% dari omzet</div></div>
        <div class="card kpi"><div class="label">Jumlah transaksi</div><div class="val">96</div><div class="hint">Rata-rata Rp 44.300</div></div>
    </div>

    <div class="two-col">
        <section class="card wide">
            <h2>Varian terlaris · 7 hari</h2>
            <div class="bar-row"><span class="name">Kulit</span><div class="bar"><i style="width:100%"></i></div><span class="count">312</span></div>
            <div class="bar-row"><span class="name">Kapal Selam Besar</span><div class="bar"><i style="width:82%"></i></div><span class="count">256</span></div>
            <div class="bar-row"><span class="name">Adaan</span><div class="bar"><i style="width:70%"></i></div><span class="count">219</span></div>
            <div class="bar-row"><span class="name">Keju</span><div class="bar"><i style="width:55%"></i></div><span class="count">172</span></div>
            <div class="bar-row"><span class="name">Udang</span><div class="bar"><i style="width:40%"></i></div><span class="count">125</span></div>
            <div class="bar-row"><span class="name">Kriting</span><div class="bar"><i style="width:28%"></i></div><span class="count">87</span></div>
        </section>
        <section class="card narrow">
            <h2>Stok menipis</h2>
            <div class="low-item"><span>Kapal Selam Besar</span><span>sisa 4 / min 10</span></div>
            <div class="low-item"><span>Kulit</span><span>sisa 7 / min 10</span></div>
            <div class="low-item"><span>Tekwan</span><span>sisa 9 / min 10</span></div>
            <p style="margin:16px 0 0"><a class="btn btn-sm btn-primary" href="{{ url('/stok') }}">Perbarui stok harian</a></p>
        </section>
    </div>
</main>
@endsection
