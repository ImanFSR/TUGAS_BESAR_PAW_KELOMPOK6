@extends('layouts.app')
@section('title', 'Master Kategori')
@section('nav')
    @include('partials.nav-owner', ['active' => 'kategori'])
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
                <h1>Master <span class="hl">kategori</span></h1>
            </div>

            <div class="table-wrap">
                <table style="min-width:420px">
                    <thead>
                        <tr><th>No</th><th>Nama kategori</th><th>Jumlah menu</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $i => $category)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <b>{{ $category->name }}</b>
                                    @if ($category->description)
                                        <div class="muted" style="font-size:13px">{{ $category->description }}</div>
                                    @endif
                                </td>
                                <td>{{ $category->menus_count }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-sm" href="{{ route('categories.edit', $category) }}">Ubah</a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="card side">
            <h2>Tambah kategori</h2>
            <form method="POST" action="{{ route('categories.store') }}" style="margin-top:16px">
                @csrf
                <div class="field">
                    <label for="name">Nama kategori</label>
                    <input id="name" name="name" class="input {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}">
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="description">Deskripsi (opsional)</label>
                    <input id="description" name="description" class="input {{ $errors->has('description') ? 'is-invalid' : '' }}" value="{{ old('description') }}">
                    @error('description') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">Simpan</button>
            </form>
        </aside>
    </div>
</main>
@endsection
