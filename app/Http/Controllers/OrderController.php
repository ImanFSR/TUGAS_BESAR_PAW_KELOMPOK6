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
        //(Haikal): tambahkan pencarian invoice, filter status/metode bayar, dan urutan di sini.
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
}
