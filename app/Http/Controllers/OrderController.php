<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Fitur #4 — antrean pesanan dan perpindahan status:
 * pending -> diproses -> selesai (dibayar), atau dibatalkan.
 */
class OrderController extends Controller
{
    public function index()
    {
        // TODO #7 (Haikal): tambahkan pencarian invoice, filter status/metode bayar, dan urutan di sini.
        $orders = Order::with('user')->latest()->simplePaginate(15);

        return view('staf.pesanan', compact('orders'));
    }

    /** Detail pesanan sekaligus tampilan struk yang bisa dicetak. */
    public function show(Order $order)
    {
        $order->load(['items.menu', 'user']);

        return view('staf.struk', compact('order'));
    }

    public function process(Order $order, OrderService $orders): RedirectResponse
    {
        $orders->process($order);

        return back()->with('status', "Pesanan {$order->invoice_no} sedang diproses.");
    }

    public function complete(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => ['required', Rule::in(Order::PAYMENTS)],
            'amount_paid' => ['required_if:payment_method,tunai', 'nullable', 'integer', 'min:0'],
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'amount_paid.required_if' => 'Uang diterima wajib diisi untuk pembayaran tunai.',
            'amount_paid.integer' => 'Uang diterima harus berupa angka bulat.',
            'amount_paid.min' => 'Uang diterima tidak boleh minus.',
        ]);

        $orders->complete($order, $data['payment_method'], (int) ($data['amount_paid'] ?? 0));

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Pembayaran tercatat. Pesanan selesai.');
    }

    public function cancel(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $orders->cancel($order, $request->user()->id);

        return back()->with('status', "Pesanan {$order->invoice_no} dibatalkan dan stok dikembalikan.");
    }
}
