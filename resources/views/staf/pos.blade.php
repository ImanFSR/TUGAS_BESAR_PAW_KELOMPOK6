@extends('layouts.app')
@section('title', 'Kasir')
@section('nav')
    @include('partials.nav-staf', ['active' => 'pos'])
@endsection
@section('content')
<main class="container">
    <div class="split">
        <section class="main">
            <h1>Pilih <span class="hl">menu</span></h1>
            <div class="toolbar">
                <input class="input" style="flex:1 1 240px" type="search" placeholder="Cari nama pempek…" aria-label="Cari menu">
                <a class="chip on" href="#">Semua</a><a class="chip" href="#">Reguler</a><a class="chip" href="#">Mini</a><a class="chip" href="#">Lainnya</a><a class="chip" href="#">Minuman</a>
            </div>

            {{-- M3: @foreach($menus as $menu) — kelas low jika stock <= min_stock, out jika stock == 0 --}}
            <div class="menu-grid">
                <div class="menu-card low"><b>Kapal Selam Besar</b><span>Rp 10.000</span><span class="stock">Menipis · sisa 4</span></div>
                <div class="menu-card"><b>Kapal Selam Sedang</b><span>Rp 5.000</span><span class="stock">Stok 32</span></div>
                <div class="menu-card"><b>Lenjer Besar</b><span>Rp 10.000</span><span class="stock">Stok 18</span></div>
                <div class="menu-card low"><b>Kulit</b><span>Rp 2.000</span><span class="stock">Menipis · sisa 7</span></div>
                <div class="menu-card"><b>Adaan</b><span>Rp 2.000</span><span class="stock">Stok 41</span></div>
                <div class="menu-card"><b>Keju</b><span>Rp 2.000</span><span class="stock">Stok 35</span></div>
                <div class="menu-card out"><b>Udang</b><span>Rp 2.000</span><span class="stock">HABIS</span></div>
                <div class="menu-card low"><b>Tekwan</b><span>Rp 10.000</span><span class="stock">Menipis · sisa 9</span></div>
            </div>
        </section>

        <aside class="card side">
            <h2>Pesanan baru</h2>
            <div class="field" style="margin-top:14px">
                <label for="kanal">Kanal</label>
                <select id="kanal" class="input"><option>Dine-in</option><option>Takeaway</option><option>Online (WhatsApp/Ojol)</option><option>Frozen pack</option></select>
            </div>
            <div class="cart-row"><span class="name">Kapal Selam Besar</span><span class="qty"><span>−</span>2<span>+</span></span><span>20.000</span></div>
            <div class="cart-row"><span class="name">Kulit</span><span class="qty"><span>−</span>5<span>+</span></span><span>10.000</span></div>
            <div class="cart-row"><span class="name">Tekwan</span><span class="qty"><span>−</span>1<span>+</span></span><span>10.000</span></div>
            <div class="alert alert-error" style="margin-top:14px">Jumlah Kulit melebihi sisa stok (7).</div>
            <div class="total"><span class="muted">Total</span><b>Rp 40.000</b></div>
            <button class="btn btn-primary btn-block">Simpan pesanan</button>
        </aside>
    </div>
</main>
@endsection
