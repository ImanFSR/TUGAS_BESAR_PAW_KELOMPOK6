@extends('layouts.app')
@section('title', 'Stok Harian')
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => 'stok'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Stok <span class="hl">harian</span></h1>
        <span class="chip">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
    </div>

    @if (session('status'))
        <div class="alert" style="background:var(--ok-bg)">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach (array_unique($errors->all()) as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('stock.update') }}">
        @csrf
        <div class="card toolbar" style="margin-bottom:16px">
            <div>
                <label for="type">Jenis perubahan</label>
                <select id="type" name="type" class="input">
                    <option value="stok_harian" @selected(old('type', 'stok_harian') === 'stok_harian')>Stok harian (awal hari)</option>
                    <option value="koreksi" @selected(old('type') === 'koreksi')>Koreksi (rusak / selisih hitung)</option>
                </select>
            </div>
            <div style="flex:1 1 240px">
                <label for="note">Catatan (opsional)</label>
                <input id="note" name="note" class="input" maxlength="255" value="{{ old('note') }}" placeholder="mis. Produksi pagi">
            </div>
            <button type="submit" class="btn btn-primary">Simpan stok</button>
        </div>

        <div class="table-wrap">
            <table style="min-width:560px">
                <thead>
                    <tr><th>Menu</th><th>Kategori</th><th>Stok sekarang</th><th>Batas menipis</th><th>Stok baru</th></tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td><b>{{ $menu->name }}</b></td>
                            <td>{{ $menu->category->name ?? '-' }}</td>
                            <td>
                                {{ $menu->stock }}
                                @if ($menu->stock <= 0)
                                    <span class="badge b-batal">Habis</span>
                                @elseif ($menu->stock <= $menu->min_stock)
                                    <span class="badge b-pending">Menipis</span>
                                @endif
                            </td>
                            <td>{{ $menu->min_stock }}</td>
                            <td>
                                <input type="number" min="0" max="99999" step="1" inputmode="numeric"
                                       name="stock[{{ $menu->id }}]" class="input {{ $errors->has('stock.'.$menu->id) ? 'is-invalid' : '' }}"
                                       style="width:110px" value="{{ old('stock.'.$menu->id, $menu->stock) }}" aria-label="Stok baru {{ $menu->name }}">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">Belum ada menu aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    <h2 style="margin-top:32px">Riwayat perubahan stok</h2>
    <div class="table-wrap">
        <table style="min-width:620px">
            <thead>
                <tr><th>Waktu</th><th>Menu</th><th>Jenis</th><th>Perubahan</th><th>Stok akhir</th><th>Oleh</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @php
                    $jenis = ['stok_harian' => 'Stok harian', 'penjualan' => 'Penjualan', 'pembatalan' => 'Pembatalan', 'koreksi' => 'Koreksi'];
                @endphp
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m H:i') }}</td>
                        <td>{{ $log->menu->name ?? '-' }}</td>
                        <td>{{ $jenis[$log->type] ?? $log->type }}</td>
                        <td><b>{{ $log->qty_change > 0 ? '+' : '' }}{{ $log->qty_change }}</b></td>
                        <td>{{ $log->stock_after }}</td>
                        <td>{{ $log->user->name ?? '-' }}</td>
                        <td class="muted">{{ $log->note ?: ($log->order_id ? 'Pesanan #' . $log->order_id : '—') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:28px">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
