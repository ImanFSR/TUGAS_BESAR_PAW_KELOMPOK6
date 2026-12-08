<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian alur transaksi (fitur #4 dan #5): POS, perhitungan total,
 * potong/kembalikan stok, status pesanan, dan pembayaran.
 */
class PosOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $staf;
    private User $owner;
    private Menu $selam;   // Rp10.000, stok 10
    private Menu $kulit;   // Rp2.000, stok 5

    protected function setUp(): void
    {
        parent::setUp();

        $this->staf = User::create(['name' => 'Kasir', 'email' => 'kasir@test.test', 'password' => 'password', 'role' => 'staf', 'is_active' => true]);
        $this->owner = User::create(['name' => 'Owner', 'email' => 'owner@test.test', 'password' => 'password', 'role' => 'owner', 'is_active' => true]);

        $cat = Category::create(['name' => 'Pempek']);
        $this->selam = Menu::create(['category_id' => $cat->id, 'name' => 'Kapal Selam Besar', 'price' => 10000, 'stock' => 10]);
        $this->kulit = Menu::create(['category_id' => $cat->id, 'name' => 'Kulit', 'price' => 2000, 'stock' => 5]);
    }

    private function placeOrder(array $items, string $channel = 'dine_in')
    {
        return $this->actingAs($this->staf)->post(route('orders.store'), [
            'channel' => $channel,
            'items' => $items,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('pos.index'))->assertRedirect(route('login'));
    }

    public function test_staf_can_open_pos_and_sees_stock_states(): void
    {
        $cat = Category::first();
        Menu::create(['category_id' => $cat->id, 'name' => 'Adaan', 'price' => 2000, 'stock' => 50]);
        Menu::create(['category_id' => $cat->id, 'name' => 'Udang', 'price' => 2000, 'stock' => 0]);

        $this->actingAs($this->staf)->get(route('pos.index'))
            ->assertOk()
            ->assertSee('Kapal Selam Besar')
            ->assertSee('Menipis · sisa 10')   // stok 10 <= batas minimum 10
            ->assertSee('Menipis · sisa 5')
            ->assertSee('Stok 50')             // stok sehat
            ->assertSee('HABIS');              // stok 0, tombol dinonaktifkan
    }

    public function test_store_order_calculates_total_and_reduces_stock(): void
    {
        $this->placeOrder([
            ['menu_id' => $this->selam->id, 'qty' => 2],
            ['menu_id' => $this->kulit->id, 'qty' => 3],
        ])->assertRedirect(route('orders.index'));

        $order = Order::firstOrFail();
        $this->assertSame(26000, $order->total);          // 2x10.000 + 3x2.000
        $this->assertSame('pending', $order->status);
        $this->assertSame(8, $this->selam->fresh()->stock);
        $this->assertSame(2, $this->kulit->fresh()->stock);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertDatabaseHas('stock_logs', ['menu_id' => $this->selam->id, 'type' => 'penjualan', 'qty_change' => -2, 'stock_after' => 8]);
    }

    public function test_order_exceeding_stock_is_rejected_and_nothing_changes(): void
    {
        $this->placeOrder([
            ['menu_id' => $this->selam->id, 'qty' => 1],
            ['menu_id' => $this->kulit->id, 'qty' => 6],   // stok hanya 5
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $this->selam->fresh()->stock);
        $this->assertSame(5, $this->kulit->fresh()->stock);
    }

    public function test_order_requires_at_least_one_item_and_valid_qty(): void
    {
        $this->actingAs($this->staf)->post(route('orders.store'), ['channel' => 'dine_in'])
            ->assertSessionHasErrors('items');

        $this->placeOrder([['menu_id' => $this->selam->id, 'qty' => 0]])
            ->assertSessionHasErrors('items.0.qty');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_status_flow_with_cash_payment_and_change(): void
    {
        $this->placeOrder([['menu_id' => $this->selam->id, 'qty' => 4]]);   // total 40.000
        $order = Order::firstOrFail();

        $this->actingAs($this->staf)->post(route('orders.process', $order))->assertRedirect();
        $this->assertSame('diproses', $order->fresh()->status);

        $this->actingAs($this->staf)
            ->post(route('orders.complete', $order), ['payment_method' => 'tunai', 'amount_paid' => 50000])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame('selesai', $order->status);
        $this->assertSame('tunai', $order->payment_method);
        $this->assertSame(10000, $order->change_amount);
        $this->assertNotNull($order->completed_at);

        $this->actingAs($this->staf)->get(route('orders.show', $order))
            ->assertOk()->assertSee('Rp 40.000')->assertSee('Rp 10.000');
    }

    public function test_cash_payment_below_total_is_rejected(): void
    {
        $this->placeOrder([['menu_id' => $this->selam->id, 'qty' => 4]]);
        $order = Order::firstOrFail();
        $this->actingAs($this->staf)->post(route('orders.process', $order));

        $this->actingAs($this->staf)
            ->post(route('orders.complete', $order), ['payment_method' => 'tunai', 'amount_paid' => 30000])
            ->assertSessionHasErrors('amount_paid');

        $this->assertSame('diproses', $order->fresh()->status);
    }

    public function test_qris_payment_is_exact_and_has_no_change(): void
    {
        $this->placeOrder([['menu_id' => $this->kulit->id, 'qty' => 5]]);   // 10.000
        $order = Order::firstOrFail();
        $this->actingAs($this->staf)->post(route('orders.process', $order));

        $this->actingAs($this->staf)->post(route('orders.complete', $order), ['payment_method' => 'qris']);

        $order->refresh();
        $this->assertSame('qris', $order->payment_method);
        $this->assertSame(10000, $order->amount_paid);
        $this->assertSame(0, $order->change_amount);
    }

    public function test_cannot_complete_a_pending_order_without_processing(): void
    {
        $this->placeOrder([['menu_id' => $this->selam->id, 'qty' => 1]]);
        $order = Order::firstOrFail();

        $this->actingAs($this->staf)
            ->post(route('orders.complete', $order), ['payment_method' => 'qris'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_cancel_restores_stock(): void
    {
        $this->placeOrder([['menu_id' => $this->selam->id, 'qty' => 3]]);
        $order = Order::firstOrFail();
        $this->assertSame(7, $this->selam->fresh()->stock);

        $this->actingAs($this->staf)->post(route('orders.cancel', $order))->assertRedirect();

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame(10, $this->selam->fresh()->stock);
        $this->assertDatabaseHas('stock_logs', ['order_id' => $order->id, 'type' => 'pembatalan', 'qty_change' => 3]);
    }

    public function test_completed_order_cannot_be_cancelled(): void
    {
        $this->placeOrder([['menu_id' => $this->kulit->id, 'qty' => 1]]);
        $order = Order::firstOrFail();
        $this->actingAs($this->staf)->post(route('orders.process', $order));
        $this->actingAs($this->staf)->post(route('orders.complete', $order), ['payment_method' => 'qris']);

        $this->actingAs($this->staf)->post(route('orders.cancel', $order))->assertSessionHasErrors('status');
        $this->assertSame('selesai', $order->fresh()->status);
        $this->assertSame(4, $this->kulit->fresh()->stock);
    }

    public function test_owner_can_view_order_list(): void
    {
        $this->placeOrder([['menu_id' => $this->kulit->id, 'qty' => 1]]);

        $this->actingAs($this->owner)->get(route('orders.index'))
            ->assertOk()
            ->assertSee('INV-' . now()->format('Ymd') . '-0001');
    }
}
