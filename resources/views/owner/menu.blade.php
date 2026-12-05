@extends('layouts.app')
@section('title', 'Master Menu')
@section('nav')
    @include('partials.nav-owner', ['active' => 'menu'])
@endsection
@section('content')
<main class="container">
    <div class="split">
        <section class="main">
            <div class="page-head">
                <h1>Master <span class="hl">menu</span></h1>
                <a class="btn btn-primary" href="{{ url('/menus/create') }}">+ Tambah menu</a>
            </div>
            <form class="toolbar" method="GET">
                <input class="input" type="search" placeholder="Cari menu…" aria-label="Cari menu">
                <select class="input" aria-label="Kategori"><option>Kategori: Semua</option><option>Pempek Reguler</option><option>Pempek Mini</option><option>Menu Lainnya</option></select>
                <select class="input" aria-label="Urutan"><option>Urut: Nama A–Z</option><option>Harga tertinggi</option><option>Stok tersedikit</option></select>
            </form>
            {{-- M3: @foreach($menus as $menu) + {{ $menus->links() }} --}}
            <div class="table-wrap">
                <table style="min-width:560px">
                    <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <tr><td><b>Kapal Selam Besar</b></td><td>Pempek Reguler</td><td>Rp 10.000</td><td>30</td><td><div class="actions"><a class="btn btn-sm" href="#">Ubah</a><button class="btn btn-sm btn-danger">Hapus</button></div></td></tr>
                        <tr><td><b>Kapal Selam Sedang</b></td><td>Pempek Reguler</td><td>Rp 5.000</td><td>40</td><td><div class="actions"><a class="btn btn-sm" href="#">Ubah</a><button class="btn btn-sm btn-danger">Hapus</button></div></td></tr>
                        <tr><td><b>Lenjer Besar</b></td><td>Pempek Reguler</td><td>Rp 10.000</td><td>30</td><td><div class="actions"><a class="btn btn-sm" href="#">Ubah</a><button class="btn btn-sm btn-danger">Hapus</button></div></td></tr>
                        <tr><td><b>Kulit</b></td><td>Pempek Mini</td><td>Rp 2.000</td><td>60</td><td><div class="actions"><a class="btn btn-sm" href="#">Ubah</a><button class="btn btn-sm btn-danger">Hapus</button></div></td></tr>
                        <tr><td><b>Tekwan</b></td><td>Menu Lainnya</td><td>Rp 10.000</td><td>20</td><td><div class="actions"><a class="btn btn-sm" href="#">Ubah</a><button class="btn btn-sm btn-danger">Hapus</button></div></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="toolbar"><a class="chip on" href="#">1</a><a class="chip" href="#">2</a><a class="chip" href="#">3</a></div>
        </section>

        <aside class="card side">
            <h2>Tambah menu</h2>
            <form method="POST" action="{{ url('/menus') }}" style="margin-top:16px">
                @csrf
                <div class="field"><label for="nama">Nama menu</label><input id="nama" name="name" class="input" value="Pempek Telur Kecil"></div>
                <div class="field"><label for="kat">Kategori</label><select id="kat" name="category_id" class="input"><option>Pempek Reguler</option></select></div>
                <div class="field"><label for="harga">Harga (Rp)</label><input id="harga" name="price" class="input is-invalid" value="-500"><div class="field-error">Harga tidak boleh minus.</div></div>
                <button class="btn btn-primary btn-block">Simpan</button>
            </form>
        </aside>
    </div>
</main>
@endsection
