@extends('layouts.app')
@section('title', 'Ubah pengguna')
@section('nav')
    @include('partials.nav-owner', ['active' => 'pengguna'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Ubah pengguna</h1>
        <a class="btn" href="{{ route('users.index') }}">← Kembali</a>
    </div>
    <section class="card" style="max-width:560px">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" class="input {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name', $user->name) }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" class="input {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ old('email', $user->email) }}">
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="role">Peran</label>
                <select id="role" name="role" class="input {{ $errors->has('role') ? 'is-invalid' : '' }}"{{ $user->id === auth()->id() ? ' disabled' : '' }}>
                    <option value="staf" {{ old('role', $user->role) === 'staf' ? 'selected' : '' }}>Staf (kasir)</option>
                    <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner</option>
                </select>
                @error('role') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password">Password (kosongkan jika tidak diganti)</label>
                <input id="password" type="password" name="password" class="input {{ $errors->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password">
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password">
            </div>
            <div class="field">
                <label style="display:flex;align-items:center;gap:10px">
                    <input type="checkbox" name="is_active" value="1" style="width:22px;height:22px" {{ old('is_active', $user->is_active) ? 'checked' : '' }}{{ $user->id === auth()->id() ? ' disabled' : '' }}>
                    Akun aktif
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan perubahan</button>
        </form>
    </section>
</main>
@endsection
