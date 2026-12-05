@extends('layouts.app')
@section('title', 'Akses ditolak')
@section('content')
<main class="auth">
    <div class="card auth-card" style="text-align:center">
        <div class="brand-mark" style="background:var(--bad-bg)">!</div>
        <h1>403</h1>
        <p class="muted" style="margin:0 0 16px">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
        <a class="btn btn-primary" href="{{ url('/') }}">Kembali</a>
    </div>
</main>
@endsection
