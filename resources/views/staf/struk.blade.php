@extends('layouts.app')
@section('title', 'Struk ' . $order->invoice_no)
@section('nav')
    @include(auth()->user()->isOwner() ? 'partials.nav-owner' : 'partials.nav-staf', ['active' => 'pesanan'])
@endsection
@section('content')
<link rel="stylesheet" href="{{ asset('css/pos.css') }}">
<main class="container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <section class="card receipt">
        <h2>Mpek-Mpek Bu Titin</h2>
        <p class="muted" style="text-align:center;margin:4px 0 12px">Struk pesanan</p>
        <hr>
        <div class="line"><span>Invoice</span><b>{{ $order->invoice_no }}</b></div>
        <div class="line"><span>Tanggal</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
        @if ($order->customer_name)
            <div class="line"><span>Pemesan</span><span>{{ $order->customer_name }}</span></div>
        @endif
        <div class="line"><span>Kasir</span><span>{{ $order->user->name }}</span></div>
        <div class="line"><span>Kanal</span><span>{{ \App\Support\OrderLabel::channel($order->channel) }}</span></div>
        <div class="line"><span>Status</span><span class="badge {{ \App\Support\OrderLabel::badge($order->status) }}">{{ \App\Support\OrderLabel::status($order->status) }}</span></div>
        <hr>
        <table>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->menu->name }}<br><span class="muted">{{ $item->qty }} × {{ \App\Support\OrderLabel::rupiah($item->price) }}</span></td>
                        <td style="text-align:right">{{ \App\Support\OrderLabel::rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>
        <div class="line"><b>Total</b><b>{{ \App\Support\OrderLabel::rupiah($order->total) }}</b></div>
        @if ($order->status === 'selesai')
            <div class="line"><span>Dibayar ({{ \App\Support\OrderLabel::payment($order->payment_method) }})</span><span>{{ \App\Support\OrderLabel::rupiah($order->amount_paid) }}</span></div>
            <div class="line"><span>Kembalian</span><span>{{ \App\Support\OrderLabel::rupiah($order->change_amount) }}</span></div>
        @endif
        @if ($order->note)
            <hr><p class="muted" style="margin:0">Catatan: {{ $order->note }}</p>
        @endif
        <hr>
        <p style="text-align:center;margin:0">Terima kasih!</p>

        <div class="actions no-print" style="justify-content:center;margin-top:18px">
            <a class="btn" href="{{ route('orders.index') }}">Kembali</a>
            @if ($order->status === 'selesai')
                <button type="button" class="btn btn-primary" onclick="window.print()">Cetak struk</button>
            @endif
        </div>
    </section>
</main>
@endsection
