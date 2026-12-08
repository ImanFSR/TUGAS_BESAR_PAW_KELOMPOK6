@extends('layouts.app')
@section('title', 'Edit Menu')
@section('nav')
    @include('partials.nav-owner', ['active' => 'menu'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Edit <span class="hl">menu</span></h1>
        <a class="btn" href="{{ route('menus.index') }}">&larr; Kembali</a>
    </div>

    <section class="card" style="max-width:560px">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px">
                Mohon periksa kembali input yang belum sesuai.
            </div>
        @endif

        <form action="{{ route('menus.update', $menu->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama menu</label>
                <input type="text" id="name" name="name" class="input @error('name') is-invalid @enderror" value="{{ old('name', $menu->name) }}" autofocus>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="input @error('category_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $menu->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="price">Harga (Rp)</label>
                <input type="number" id="price" name="price" min="0" step="1" class="input @error('price') is-invalid @enderror" value="{{ old('price', $menu->price) }}">
                @error('price')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="stock">Stok</label>
                <input type="number" id="stock" name="stock" min="0" step="1" class="input @error('stock') is-invalid @enderror" value="{{ old('stock', $menu->stock) }}">
                @error('stock')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="min_stock">Batas stok menipis</label>
                <input type="number" id="min_stock" name="min_stock" min="0" step="1" class="input @error('min_stock') is-invalid @enderror" value="{{ old('min_stock', $menu->min_stock) }}">
                @error('min_stock')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0">
                    <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $menu->is_active) style="width:18px;height:18px;accent-color:var(--ink)">
                    Menu aktif / dijual
                </label>
            </div>

            <div class="actions" style="margin-top:20px">
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                <a href="{{ route('menus.index') }}" class="btn">Batal</a>
            </div>
        </form>
    </section>
</main>
@endsection
