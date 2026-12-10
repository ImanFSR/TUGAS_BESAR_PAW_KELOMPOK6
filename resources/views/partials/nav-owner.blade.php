<header class="topbar">
    <a class="brand" href="{{ url('/dashboard') }}"><span class="brand-mark">M</span> Mpek-Mpek Bu Titin</a>
    <nav class="nav">
        <a class="{{ $active == 'dashboard' ? 'on' : '' }}" href="{{ url('/dashboard') }}">Dashboard</a>
        <a class="{{ $active == 'pesanan' ? 'on' : '' }}" href="{{ url('/pesanan') }}">Pesanan</a>
        <a class="{{ $active == 'menu' ? 'on' : '' }}" href="{{ url('/menus') }}">Menu</a>
        <a class="{{ $active == 'kategori' ? 'on' : '' }}" href="{{ url('/categories') }}">Kategori</a>
        <a class="{{ $active == 'stok' ? 'on' : '' }}" href="{{ url('/stok') }}">Stok Harian</a>
        <a class="{{ $active == 'pengguna' ? 'on' : '' }}" href="{{ url('/users') }}">Pengguna</a>
        <a class="{{ $active == 'laporan' ? 'on' : '' }}" href="{{ url('/laporan') }}">Laporan</a>
    </nav>
    <div class="user">
        <span>{{ auth()->user()->name ?? 'Ibu Titin' }} · Owner</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm">Logout</button>
        </form>
    </div>
</header>
