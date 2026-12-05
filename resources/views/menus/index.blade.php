@extends('layouts.app')
@section('title', 'Master Menu')
@section('nav')
    @include('partials.nav-owner', ['active' => 'menu'])
@endsection
@section('content')
<main class="container">
    @if (session('success'))
        <div class="alert" style="background:var(--ok-bg)">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="split">
        <section class="main">
            <div class="page-head">
                <h1>Master <span class="hl">menu</span></h1>
                <a class="btn btn-primary" href="{{ route('menus.create') }}">+ Tambah menu</a>
            </div>

            <form class="toolbar" method="GET" action="{{ route('menus.index') }}">
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu…" aria-label="Cari menu">
                <select class="input" name="category_id" aria-label="Kategori" onchange="this.form.submit()">
                    <option value="">Kategori: Semua</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <select class="input" name="sort" aria-label="Urutan" onchange="this.form.submit()">
                    <option value="" @selected(!request('sort'))>Urut: Nama A–Z</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                    <option value="stock_asc" @selected(request('sort') === 'stock_asc')>Stok tersedikit</option>
                </select>
                <button type="submit" class="btn btn-sm">Cari</button>
                @if (request('q') || request('category_id') || request('sort'))
                    <a class="btn btn-sm" href="{{ route('menus.index') }}">Reset</a>
                @endif
            </form>

            <div class="table-wrap">
                <table style="min-width:560px">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            <tr>
                                <td><b>{{ $menu->name }}</b></td>
                                <td>{{ $menu->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td>
                                    {{ $menu->stock }}
                                    @if ($menu->isLowStock())
                                        <span class="badge b-pending" style="margin-left:4px">Min {{ $menu->min_stock }}</span>
                                    @else
                                        <span class="muted" style="font-size:13px">/ min {{ $menu->min_stock }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($menu->is_active)
                                        <span class="badge b-selesai">Aktif</span>
                                    @else
                                        <span class="badge b-batal">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-sm" href="{{ route('menus.edit', $menu->id) }}">Ubah</a>
                                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="muted" style="text-align:center;padding:24px">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($menus->hasPages())
                <div class="toolbar">
                    @if (!$menus->onFirstPage())
                        <a class="chip" href="{{ $menus->previousPageUrl() }}">&laquo;</a>
                    @endif
                    @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                        <a class="chip {{ $page === $menus->currentPage() ? 'on' : '' }}" href="{{ $url }}">{{ $page }}</a>
                    @endforeach
                    @if ($menus->hasMorePages())
                        <a class="chip" href="{{ $menus->nextPageUrl() }}">&raquo;</a>
                    @endif
                </div>
            @endif
        </section>

        <aside class="card side">
            <h2>Tambah menu</h2>
            <form method="POST" action="{{ route('menus.store') }}" style="margin-top:16px" novalidate>
                @csrf
                <div class="field">
                    <label for="nama">Nama menu</label>
                    <input id="nama" name="name" type="text" class="input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Kapal Selam Besar">
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="kat">Kategori</label>
                    <select id="kat" name="category_id" class="input @error('category_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" name="price" type="number" min="0" step="1" class="input @error('price') is-invalid @enderror" value="{{ old('price', 0) }}">
                    @error('price')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="stok">Stok awal</label>
                    <input id="stok" name="stock" type="number" min="0" step="1" class="input @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}">
                    @error('stock')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="min_stok">Batas stok menipis</label>
                    <input id="min_stok" name="min_stock" type="number" min="0" step="1" class="input @error('min_stock') is-invalid @enderror" value="{{ old('min_stock', 10) }}">
                    @error('min_stock')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0">
                        <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : true) style="width:18px;height:18px;accent-color:var(--ink)">
                        Menu aktif / dijual
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan</button>
            </form>
        </aside>
    </div>
</main>
@endsection
