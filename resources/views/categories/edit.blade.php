@extends('layouts.app')
@section('title', 'Ubah Kategori')
@section('nav')
    @include('partials.nav-owner', ['active' => 'kategori'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Ubah <span class="hl">kategori</span></h1>
        <a class="btn" href="{{ route('categories.index') }}">← Kembali</a>
    </div>
    <section class="card" style="max-width:560px">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">Nama kategori</label>
                <input id="name" name="name" class="input {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name', $category->name) }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="description">Deskripsi (opsional)</label>
                <input id="description" name="description" class="input {{ $errors->has('description') ? 'is-invalid' : '' }}" value="{{ old('description', $category->description) }}">
                @error('description') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan perubahan</button>
        </form>
    </section>
</main>
@endsection
