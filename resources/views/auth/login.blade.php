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
            <div style="position:relative;display:flex;align-items:center">
                <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror" placeholder="••••••••" style="padding-right:42px;width:100%">
                <button type="button" id="togglePassword" aria-label="Tampilkan atau sembunyikan password"
                        style="position:absolute;right:10px;background:none;border:none;padding:4px;cursor:pointer;color:inherit;opacity:.7;display:inline-flex;align-items:center">
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                    </svg>
                </button>
            </div>
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary btn-block">Masuk</button>
    </form>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeOffIcon = document.getElementById('eyeOffIcon');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeIcon.style.display = isHidden ? 'none' : 'inline';
            eyeOffIcon.style.display = isHidden ? 'inline' : 'none';
        });
    }
});
</script>
@endsection