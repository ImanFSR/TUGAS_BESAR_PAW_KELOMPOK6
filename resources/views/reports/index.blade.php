@extends('layouts.app')
@section('title', 'Laporan')
@section('nav')
    @include('partials.nav-owner', ['active' => 'laporan'])
@endsection
@section('content')
@php $query = ['dari' => $dari, 'sampai' => $sampai, 'metode' => $metode]; @endphp
<main class="container">
    <h1>Laporan <span class="hl">penjualan</span></h1>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    <form class="card toolbar" method="GET" action="{{ route('reports.index') }}">
        <div>
            <label for="dari">Dari tanggal</label>
            <input id="dari" type="date" name="dari" class="input {{ $errors->has('dari') ? 'is-invalid' : '' }}" value="{{ old('dari', $dari) }}">
        </div>
        <div>
            <label for="sampai">Sampai tanggal</label>
            <input id="sampai" type="date" name="sampai" class="input {{ $errors->has('sampai') ? 'is-invalid' : '' }}" value="{{ old('sampai', $sampai) }}">
        </div>
        <div>
            <label for="metode">Metode</label>
            <select id="metode" name="metode" class="input">
                <option value="">Semua</option>
                <option value="tunai" @selected($metode === 'tunai')>Tunai</option>
                <option value="qris" @selected($metode === 'qris')>QRIS</option>
            </select>
        </div>
        <button class="btn btn-primary">Tampilkan</button>
        <span style="flex-grow:1"></span>
        <a class="btn" href="{{ route('reports.csv', $query) }}">Export CSV</a>
        <a class="btn" href="{{ route('reports.print', $query) }}" target="_blank" rel="noopener">Export PDF</a>
    </form>

    <div class="kpi-grid">
        <div class="card kpi sun"><div class="label">Total omzet</div><div class="val">{{ \App\Support\OrderLabel::rupiah($sum['total']) }}</div></div>
        <div class="card kpi"><div class="label">Tunai</div><div class="val">{{ \App\Support\OrderLabel::rupiah($sum['tunai']) }}</div></div>
        <div class="card kpi"><div class="label">QRIS</div><div class="val">{{ \App\Support\OrderLabel::rupiah($sum['qris']) }}</div></div>
        <div class="card kpi"><div class="label">Jumlah transaksi</div><div class="val">{{ number_format($sum['transaksi'], 0, ',', '.') }}</div></div>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Tunai</th><th>QRIS</th><th>Total</th></tr></thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td><b>{{ \Carbon\Carbon::parse($r->tanggal)->locale('id')->translatedFormat('d M Y') }}</b></td>
                        <td>{{ $r->transaksi }}</td>
                        <td>{{ \App\Support\OrderLabel::rupiah($r->tunai) }}</td>
                        <td>{{ \App\Support\OrderLabel::rupiah($r->qris) }}</td>
                        <td><b>{{ \App\Support\OrderLabel::rupiah($r->total) }}</b></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">Tidak ada transaksi selesai pada rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
