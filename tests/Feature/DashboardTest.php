<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'email' => "$role@t.test", 'password' => 'password12', 'role' => $role, 'is_active' => true]);
    }

    private function order(User $u, string $status, int $total, ?string $method, $at, ?Menu $menu = null, int $qty = 1): Order
    {
        $o = Order::create(['invoice_no' => 'INV-' . uniqid(), 'user_id' => $u->id, 'channel' => 'dine_in', 'status' => $status]);
        if ($menu) {
            $o->items()->create(['menu_id' => $menu->id, 'qty' => $qty, 'price' => $menu->price, 'subtotal' => $qty * $menu->price]);
        }
        $o->forceFill(['total' => $total, 'payment_method' => $method, 'amount_paid' => $total, 'change_amount' => 0,
            'completed_at' => $status === 'selesai' ? $at : null])->save();

        return $o;
    }

    public function test_only_owner_can_open_dashboard(): void
    {
        $this->actingAs($this->user('staf'))->get('/dashboard')->assertForbidden();
        $this->actingAs($this->user('owner'))->get('/dashboard')->assertOk();
    }

    public function test_empty_state_does_not_crash(): void
    {
        $this->actingAs($this->user('owner'))->get('/dashboard')
            ->assertOk()->assertSee('Rp 0')->assertSee('Belum ada penjualan')->assertSee('Semua stok aman');
    }

    public function test_kpis_count_only_completed_orders_today(): void
    {
        $owner = $this->user('owner');
        $cat = Category::create(['name' => 'Mini']);
        $menu = Menu::create(['category_id' => $cat->id, 'name' => 'Kulit', 'price' => 2000, 'stock' => 3, 'min_stock' => 10, 'is_active' => true]);

        $this->order($owner, 'selesai', 30000, 'tunai', now(), $menu, 5);
        $this->order($owner, 'selesai', 20000, 'qris', now(), $menu, 3);
        $this->order($owner, 'dibatalkan', 99000, null, now());      // tidak dihitung
        $this->order($owner, 'pending', 88000, null, now());         // tidak dihitung
        $this->order($owner, 'selesai', 40000, 'tunai', now()->subDay()); // kemarin

        $res = $this->actingAs($owner)->get('/dashboard')->assertOk();
        $res->assertViewHas('omzet', fn ($o) => $o['total'] === 50000 && $o['tunai'] === 30000 && $o['qris'] === 20000 && $o['transaksi'] === 2);
        $res->assertViewHas('rataRata', 25000);
        $res->assertViewHas('selisih', 25);            // 50.000 vs 40.000 kemarin = naik 25%
        $res->assertViewHas('pesananAktif', 1);
        $res->assertViewHas('terlaris', fn ($t) => $t->first()->name === 'Kulit' && (int) $t->first()->terjual === 8);
        $res->assertSee('Kulit')->assertSee('sisa 3 / min 10');
    }
}
