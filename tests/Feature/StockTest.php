<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\StockLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staf'): User
    {
        return User::create(['name' => $role, 'email' => "$role@t.test", 'password' => 'password12', 'role' => $role, 'is_active' => true]);
    }

    private function menu(string $name, int $stock, bool $active = true): Menu
    {
        $cat = Category::firstOrCreate(['name' => 'Mini']);

        return Menu::create(['category_id' => $cat->id, 'name' => $name, 'price' => 2000, 'stock' => $stock, 'min_stock' => 10, 'is_active' => $active]);
    }

    public function test_guest_is_redirected_and_both_roles_can_open(): void
    {
        $this->get('/stok')->assertRedirect('/login');
        $this->actingAs($this->user('staf'))->get('/stok')->assertOk()->assertSee('Stok');
        $this->actingAs($this->user('owner'))->get('/stok')->assertOk();
    }

    public function test_update_changes_only_modified_menus_and_writes_logs(): void
    {
        $u = $this->user();
        $a = $this->menu('Kulit', 5);
        $b = $this->menu('Adaan', 20);
        $off = $this->menu('Nonaktif', 1, false);

        $this->actingAs($u)->post('/stok', [
            'type' => 'stok_harian', 'note' => 'Produksi pagi',
            'stock' => [$a->id => 60, $b->id => 20, $off->id => 99],
        ])->assertRedirect('/stok')->assertSessionHas('status', 'Stok 1 menu berhasil diperbarui.');

        $this->assertSame(60, $a->fresh()->stock);
        $this->assertSame(20, $b->fresh()->stock);
        $this->assertSame(1, $off->fresh()->stock); // menu nonaktif diabaikan

        $log = StockLog::first();
        $this->assertSame(1, StockLog::count());
        $this->assertSame([$a->id, $u->id, 'stok_harian', 55, 60, 'Produksi pagi'],
            [$log->menu_id, $log->user_id, $log->type, $log->qty_change, $log->stock_after, $log->note]);
    }

    public function test_correction_type_and_no_change_message(): void
    {
        $u = $this->user();
        $a = $this->menu('Kulit', 30);

        $this->actingAs($u)->post('/stok', ['type' => 'koreksi', 'stock' => [$a->id => 28]]);
        $this->assertSame('koreksi', StockLog::first()->type);
        $this->assertSame(-2, StockLog::first()->qty_change);

        $this->actingAs($u)->post('/stok', ['type' => 'koreksi', 'stock' => [$a->id => 28]])
            ->assertSessionHas('status', 'Tidak ada perubahan stok.');
        $this->assertSame(1, StockLog::count());
    }

    public function test_validation_rejects_negative_text_and_bad_type(): void
    {
        $u = $this->user();
        $a = $this->menu('Kulit', 30);

        $this->actingAs($u)->post('/stok', ['type' => 'stok_harian', 'stock' => [$a->id => -5]])->assertSessionHasErrors('stock.*');
        $this->actingAs($u)->post('/stok', ['type' => 'stok_harian', 'stock' => [$a->id => 'banyak']])->assertSessionHasErrors('stock.*');
        $this->actingAs($u)->post('/stok', ['type' => 'hack', 'stock' => [$a->id => 5]])->assertSessionHasErrors('type');
        $this->assertSame(30, $a->fresh()->stock);
        $this->assertSame(0, StockLog::count());
    }
}
