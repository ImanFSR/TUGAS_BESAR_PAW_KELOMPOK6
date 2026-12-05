@extends('layouts.app')
@section('title', 'Login')
@section('content')
<main class="auth">
    <form class="card auth-card" method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="brand-mark">M</div>
        <h1 style="text-align:center">Mpek-Mpek <span class="hl">Bu Titin</span></h1>
        <p class="muted" style="text-align:center;margin:0 0 16px">Masuk ke sistem kasir &amp; stok</p>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="owner@bututin.test" autofocus>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror" placeholder="••••••••">
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary btn-block">Masuk</button>
    </form>
</main>
@endsection
