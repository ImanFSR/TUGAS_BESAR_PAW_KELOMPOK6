<header class="topbar">
    <a class="brand" href="{{ url('/pos') }}"><span class="brand-mark">M</span> Mpek-Mpek Bu Titin</a>
    <nav class="nav">
        <a class="{{ $active == 'pos' ? 'on' : '' }}" href="{{ url('/pos') }}">Kasir (POS)</a>
        <a class="{{ $active == 'pesanan' ? 'on' : '' }}" href="{{ url('/pesanan') }}">Pesanan</a>
        <a class="{{ $active == 'stok' ? 'on' : '' }}" href="{{ url('/stok') }}">Stok Harian</a>
    </nav>
    <div class="user">
        <span>{{ auth()->user()->name ?? 'Staf Kasir' }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm">Logout</button>
        </form>
    </div>
</header>
