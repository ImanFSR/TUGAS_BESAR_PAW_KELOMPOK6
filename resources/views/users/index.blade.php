@extends('layouts.app')
@section('title', 'Master Pengguna')
@section('nav')
    @include('partials.nav-owner', ['active' => 'pengguna'])
@endsection
@section('content')
<main class="container">
    <div class="page-head">
        <h1>Master <span class="hl">pengguna</span></h1>
        <a class="btn btn-primary" href="{{ route('users.create') }}">+ Tambah pengguna</a>
    </div>

    @if (session('success'))
        <div class="alert" style="background:var(--ok-bg)">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form class="toolbar" method="GET" action="{{ route('users.index') }}">
        <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / email…" aria-label="Cari pengguna">
        <select class="input" name="role" aria-label="Peran" onchange="this.form.submit()">
            <option value="">Peran: Semua</option>
            <option value="owner" @selected(request('role') === 'owner')>Owner</option>
            <option value="staf" @selected(request('role') === 'staf')>Staf</option>
        </select>
        <button type="submit" class="btn btn-sm">Cari</button>
        @if (request('q') || request('role'))
            <a class="btn btn-sm" href="{{ route('users.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table style="min-width:560px">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><b>{{ $user->name }}</b>@if ($user->id === auth()->id()) <span class="muted">(Anda)</span>@endif</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role === 'owner' ? 'Owner' : 'Staf' }}</td>
                        <td><span class="badge {{ $user->is_active ? 'b-selesai' : 'b-batal' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-sm" href="{{ route('users.edit', $user) }}">Ubah</a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
