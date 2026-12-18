@extends('layouts.app')
@section('title', 'Pesanan')
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => 'pesanan'])
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('css/pos.css') }}">
<main class="container">
    <h1>Antrean <span class="hl">pesanan</span></h1>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    <form class="toolbar" method="GET" action="{{ route('orders.index') }}">
        <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari invoice / nama…" aria-label="Cari invoice atau nama pemesan">
        <select class="input" name="status" aria-label="Filter status" onchange="this.form.submit()">
            <option value="">Status: Semua</option>
            @foreach (\App\Models\Order::STATUSES as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Support\OrderLabel::status($s) }}</option>
            @endforeach
        </select>
        <select class="input" name="payment" aria-label="Filter pembayaran" onchange="this.form.submit()">
            <option value="">Bayar: Semua</option>
            <option value="tunai" @selected(request('payment') === 'tunai')>Tunai</option>
            <option value="qris" @selected(request('payment') === 'qris')>QRIS</option>
        </select>
        <select class="input" name="sort" aria-label="Urutan" onchange="this.form.submit()">
            <option value="terbaru" @selected(in_array(request('sort'), [null, '', 'terbaru'], true))>Urut: Terbaru</option>
            <option value="terlama" @selected(request('sort') === 'terlama')>Urut: Terlama</option>
            <option value="terbesar" @selected(in_array(request('sort'), ['terbesar', 'total'], true))>Total terbesar</option>
            <option value="terkecil" @selected(request('sort') === 'terkecil')>Total terkecil</option>
        </select>
        <button type="submit" class="btn btn-sm">Cari</button>
        @if (request()->hasAny(['q', 'status', 'payment', 'sort']) && (request('q') || request('status') || request('payment') || request('sort')))
            <a class="btn btn-sm" href="{{ route('orders.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Invoice</th><th>Pemesan</th><th>Waktu</th><th>Kanal</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('orders.show', $order) }}"><b>{{ $order->invoice_no }}</b></a></td>
                        <td>{{ $order->customer_name ?: '-' }}</td>
                        <td>{{ $order->created_at->format('d/m H:i') }}</td>
                        <td>{{ \App\Support\OrderLabel::channel($order->channel) }}</td>
                        <td>{{ \App\Support\OrderLabel::rupiah($order->total) }}</td>
                        <td>
                            <span class="badge {{ \App\Support\OrderLabel::badge($order->status) }}">{{ \App\Support\OrderLabel::status($order->status) }}</span>
                            <span class="muted">{{ \App\Support\OrderLabel::payment($order->payment_method) }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                @if ($order->status === 'pending')
                                    <form method="POST" action="{{ route('orders.process', $order) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-primary">Proses</button>
                                    </form>
                                @endif
                                @if ($order->status === 'diproses')
                                    <button type="button" class="btn btn-sm btn-primary js-pay"
                                            data-action="{{ route('orders.complete', $order) }}"
                                            data-total="{{ $order->total }}"
                                            data-invoice="{{ $order->invoice_no }}{{ $order->customer_name ? ' · ' . $order->customer_name : '' }}">Selesaikan &amp; bayar</button>
                                @endif
                                @if (in_array($order->status, ['pending', 'diproses'], true))
                                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">Batal</button>
                                    </form>
                                @endif
                                @if ($order->status === 'selesai')
                                    <a class="btn btn-sm" href="{{ route('orders.show', $order) }}">Struk</a>
                                @endif
                                @if ($order->status === 'dibatalkan')
                                    <span class="muted">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:28px">Belum ada pesanan. Buat pesanan pertama dari halaman Kasir.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        @if ($orders->previousPageUrl())<a class="chip" href="{{ $orders->previousPageUrl() }}">‹ Sebelumnya</a>@endif
        @if ($orders->nextPageUrl())<a class="chip" href="{{ $orders->nextPageUrl() }}">Berikutnya ›</a>@endif
    </div>
</main>

<dialog id="payDialog" class="card pay-dialog">
    <form method="POST" id="payForm" action="">
        @csrf
        <h2>Selesaikan &amp; bayar</h2>
        <p class="muted" style="margin:4px 0 0"><span id="payInvoice"></span> · Total <b id="payTotal"></b></p>

        <div class="pay-methods">
            <label><input type="radio" name="payment_method" value="tunai" checked><span class="chip">Tunai</span></label>
            <label><input type="radio" name="payment_method" value="qris"><span class="chip">QRIS</span></label>
        </div>

        <div class="field" id="cashBox">
            <label for="amountPaid">Uang diterima (Rp)</label>
            <input id="amountPaid" name="amount_paid" type="number" min="0" step="1" class="input" inputmode="numeric">
        </div>
        <p class="muted" id="qrisNote" hidden style="margin-top:0">QRIS dibayar pas sesuai total tagihan.</p>

        <div class="total"><span class="muted">Kembalian</span><b id="payChange">Rp 0</b></div>

        <div class="actions" style="justify-content:flex-end">
            <button type="button" class="btn" id="payClose">Tutup</button>
            <button class="btn btn-primary">Konfirmasi lunas</button>
        </div>
    </form>
</dialog>

<script>
(function () {
    var dialog = document.getElementById('payDialog');
    var form = document.getElementById('payForm');
    var amount = document.getElementById('amountPaid');
    var cashBox = document.getElementById('cashBox');
    var qrisNote = document.getElementById('qrisNote');
    var changeEl = document.getElementById('payChange');
    var total = 0;

    function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
    function method() { return form.querySelector('input[name=payment_method]:checked').value; }

    function refresh() {
        var cash = method() === 'tunai';
        cashBox.hidden = !cash;
        qrisNote.hidden = cash;
        amount.disabled = !cash;
        var paid = parseInt(amount.value, 10) || 0;
        changeEl.textContent = rupiah(cash ? Math.max(0, paid - total) : 0);
    }

    document.querySelectorAll('.js-pay').forEach(function (btn) {
        btn.addEventListener('click', function () {
            total = parseInt(btn.dataset.total, 10) || 0;
            form.action = btn.dataset.action;
            document.getElementById('payInvoice').textContent = btn.dataset.invoice;
            document.getElementById('payTotal').textContent = rupiah(total);
            form.querySelector('input[value=tunai]').checked = true;
            amount.value = '';
            refresh();
            dialog.showModal();
            amount.focus();
        });
    });

    form.addEventListener('input', refresh);
    document.getElementById('payClose').addEventListener('click', function () { dialog.close(); });
})();
</script>
@endsection
