@extends('layouts.app')
@section('title', $title)
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => ''])
@endsection
@section('content')
<main class="container">
    <h1>{{ $title }}</h1>
    <div class="card">
        <p style="margin:0">Halaman ini belum dikerjakan. Pemilik fiturnya akan mengganti route ini di <code>routes/web.php</code>.</p>
    </div>
</main>
@endsection
