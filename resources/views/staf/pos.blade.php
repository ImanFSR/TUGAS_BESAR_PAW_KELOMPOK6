@extends('layouts.app')
@section('title', 'Kasir')
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => 'pos'])
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('css/pos.css') }}">
<main class="container">
    <div class="split">
        <section class="main">
            <h1>Pilih <span class="hl">menu</span></h1>

            <div class="toolbar">
                <input id="search" class="input" style="flex:1 1 240px" type="search" placeholder="Cari nama pempek…" aria-label="Cari menu">
                <button type="button" class="chip on" data-cat="all">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" class="chip" data-cat="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>

            @if ($menus->isEmpty())
                <div class="card">Belum ada menu aktif. Minta Owner menambahkan menu terlebih dahulu.</div>
            @endif

            <div class="menu-grid" id="menuGrid">
                @foreach ($menus as $menu)
                    @php
                        $out = $menu->stock <= 0;
                        $low = ! $out && $menu->isLowStock();
                    @endphp
                    <button type="button" class="menu-card {{ $out ? 'out' : ($low ? 'low' : '') }}"
                            data-id="{{ $menu->id }}" data-cat="{{ $menu->category_id }}" data-name="{{ $menu->name }}"
                            @disabled($out)>
                        <b>{{ $menu->name }}</b>
                        <span>{{ \App\Support\OrderLabel::rupiah($menu->price) }}</span>
                        <span class="stock">{{ $out ? 'HABIS' : ($low ? 'Menipis · sisa ' . $menu->stock : 'Stok ' . $menu->stock) }}</span>
                    </button>
                @endforeach
            </div>
        </section>

        <aside class="card side">
            <form id="orderForm" method="POST" action="{{ route('orders.store') }}" novalidate>
                @csrf
                <h2>Pesanan baru</h2>

                @if ($errors->any())
                    <div class="alert alert-error" style="margin-top:14px">
                        @foreach ($errors->all() as $message)
                            <div>{{ $message }}</div>
                        @endforeach
                    </div>
                @endif
                <div class="alert alert-error" id="clientAlert" style="margin-top:14px" hidden></div>

                <div class="field" style="margin-top:14px">
                    <label for="customer_name">Nama pemesan (opsional)</label>
                    <input id="customer_name" name="customer_name" class="input" maxlength="100" placeholder="Contoh: Meli" value="{{ old('customer_name') }}" autocomplete="off">
                </div>

                <div class="field" style="margin-top:14px">
                    <label for="kanal">Kanal</label>
                    <select id="kanal" name="channel" class="input">
                        @foreach (\App\Models\Order::CHANNELS as $channel)
                            <option value="{{ $channel }}" @selected(old('channel', 'dine_in') === $channel)>{{ \App\Support\OrderLabel::channel($channel) }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="cartRows"></div>
                <p id="cartEmpty" class="muted cart-empty">Belum ada item. Klik menu di sebelah kiri.</p>

                <div class="field" style="margin-top:12px">
                    <label for="note">Catatan (opsional)</label>
                    <input id="note" name="note" class="input" maxlength="255" value="{{ old('note') }}">
                </div>

                <div class="total"><span class="muted">Total</span><b id="cartTotal">Rp 0</b></div>

                <div id="hiddenItems"></div>
                <button id="submitBtn" class="btn btn-primary btn-block" disabled>Simpan pesanan</button>
            </form>
        </aside>
    </div>
</main>

<script>
(function () {
    // Data menu dari server (id => nama, harga, stok). Total akhir tetap dihitung ulang oleh server.
    var MENUS = @json($menus->mapWithKeys(fn ($m) => [$m->id => ['name' => $m->name, 'price' => $m->price, 'stock' => $m->stock]]));
    var OLD = @json(old('items', []));
    var cart = {};

    var rows = document.getElementById('cartRows');
    var empty = document.getElementById('cartEmpty');
    var totalEl = document.getElementById('cartTotal');
    var hidden = document.getElementById('hiddenItems');
    var submitBtn = document.getElementById('submitBtn');
    var alertBox = document.getElementById('clientAlert');
    var form = document.getElementById('orderForm');

    function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

    function warn(msg) {
        alertBox.textContent = msg;
        alertBox.hidden = !msg;
    }

    function change(id, delta) {
        var m = MENUS[id];
        var next = (cart[id] || 0) + delta;
        if (next > m.stock) { warn('Stok ' + m.name + ' tidak cukup (sisa ' + m.stock + ').'); return; }
        warn('');
        if (next <= 0) { delete cart[id]; } else { cart[id] = next; }
        render();
    }

    function button(label, text, fn) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'qty-btn';
        b.textContent = text;
        b.setAttribute('aria-label', label);
        b.addEventListener('click', fn);
        return b;
    }

    function render() {
        rows.innerHTML = '';
        hidden.innerHTML = '';
        var total = 0, i = 0;

        Object.keys(cart).forEach(function (id) {
            var m = MENUS[id], qty = cart[id], sub = qty * m.price;
            total += sub;

            var row = document.createElement('div');
            row.className = 'cart-row';

            var name = document.createElement('span');
            name.className = 'name';
            name.textContent = m.name;

            var q = document.createElement('span');
            q.className = 'qty';
            var count = document.createElement('b');
            count.textContent = qty;
            q.appendChild(button('Kurangi ' + m.name, '−', function () { change(id, -1); }));
            q.appendChild(count);
            q.appendChild(button('Tambah ' + m.name, '+', function () { change(id, 1); }));

            var s = document.createElement('span');
            s.className = 'sub';
            s.textContent = Number(sub).toLocaleString('id-ID');

            row.appendChild(name); row.appendChild(q); row.appendChild(s);
            rows.appendChild(row);

            ['menu_id', 'qty'].forEach(function (field) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'items[' + i + '][' + field + ']';
                input.value = field === 'menu_id' ? id : qty;
                hidden.appendChild(input);
            });
            i++;
        });

        empty.hidden = i > 0;
        totalEl.textContent = rupiah(total);
        submitBtn.disabled = i === 0;
    }

    // Klik kartu menu = tambah 1
    document.getElementById('menuGrid').addEventListener('click', function (e) {
        var card = e.target.closest('.menu-card');
        if (card && !card.disabled) { change(card.dataset.id, 1); }
    });

    // Filter kategori + pencarian (sisi klien)
    var activeCat = 'all';
    var search = document.getElementById('search');
    function applyFilter() {
        var term = search.value.trim().toLowerCase();
        document.querySelectorAll('.menu-card').forEach(function (card) {
            var okCat = activeCat === 'all' || card.dataset.cat === activeCat;
            var okName = card.dataset.name.toLowerCase().indexOf(term) !== -1;
            card.hidden = !(okCat && okName);
        });
    }
    search.addEventListener('input', applyFilter);
    document.querySelectorAll('.toolbar .chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            document.querySelectorAll('.toolbar .chip').forEach(function (c) { c.classList.remove('on'); });
            chip.classList.add('on');
            activeCat = chip.dataset.cat;
            applyFilter();
        });
    });

    form.addEventListener('submit', function () { submitBtn.disabled = true; });

    // Pulihkan keranjang jika server menolak (mis. stok kurang)
    (Array.isArray(OLD) ? OLD : Object.values(OLD)).forEach(function (o) {
        if (o && MENUS[o.menu_id]) { cart[String(o.menu_id)] = parseInt(o.qty, 10) || 1; }
    });
    render();
})();
</script>
@endsection
