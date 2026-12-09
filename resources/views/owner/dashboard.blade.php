@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav')
    @include('partials.nav-owner', ['active' => 'dashboard'])
@endsection
@section('content')
@php
    use App\Support\OrderLabel;
    $persen = fn ($bagian) => $omzet['total'] > 0 ? round($bagian / $omzet['total'] * 100) : 0;
@endphp
<main class="container">
    <div class="page-head">
        <h1>Dashboard <span class="hl">hari ini</span></h1>
        <div class="actions">
            <a class="chip" href="{{ route('orders.index') }}">{{ $pesananAktif }} pesanan aktif</a>
            <span class="chip">{{ $tanggal }}</span>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="card kpi sun">
            <div class="label">Omzet hari ini</div>
            <div class="val">{{ OrderLabel::rupiah($omzet['total']) }}</div>
            <div class="hint">
                @if ($selisih === null)
                    Belum ada omzet kemarin sebagai pembanding
                @else
                    {{ $selisih >= 0 ? '▲' : '▼' }} {{ abs($selisih) }}% dibanding kemarin
                @endif
            </div>
        </div>
        <div class="card kpi">
            <div class="label">Tunai</div>
            <div class="val">{{ OrderLabel::rupiah($omzet['tunai']) }}</div>
            <div class="hint">{{ $persen($omzet['tunai']) }}% dari omzet</div>
        </div>
        <div class="card kpi">
            <div class="label">QRIS</div>
            <div class="val">{{ OrderLabel::rupiah($omzet['qris']) }}</div>
            <div class="hint">{{ $persen($omzet['qris']) }}% dari omzet</div>
        </div>
        <div class="card kpi">
            <div class="label">Jumlah transaksi</div>
            <div class="val">{{ number_format($omzet['transaksi'], 0, ',', '.') }}</div>
            <div class="hint">Rata-rata {{ OrderLabel::rupiah($rataRata) }}</div>
        </div>
    </div>

    <div class="two-col">
        <section class="card wide">
            <h2>Varian terlaris · 7 hari</h2>
            @forelse ($terlaris as $item)
                <div class="bar-row">
                    <span class="name">{{ $item->name }}</span>
                    <div class="bar"><i style="width:{{ $maks > 0 ? round($item->terjual / $maks * 100) : 0 }}%"></i></div>
                    <span class="count">{{ $item->terjual }}</span>
                </div>
            @empty
                <p class="muted" style="margin:16px 0 0">Belum ada penjualan selesai dalam 7 hari terakhir.</p>
            @endforelse
        </section>

        <section class="card narrow">
            <h2>Stok menipis</h2>
            @forelse ($stokMenipis as $menu)
                <div class="low-item"><span>{{ $menu->name }}</span><span>sisa {{ $menu->stock }} / min {{ $menu->min_stock }}</span></div>
            @empty
                <p class="muted" style="margin:16px 0 0">Semua stok aman.</p>
            @endforelse
            <p style="margin:16px 0 0"><a class="btn btn-sm btn-primary" href="{{ url('/stok') }}">Perbarui stok harian</a></p>
        </section>
    </div>
</main>
@endsection
