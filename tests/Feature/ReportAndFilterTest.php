<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndFilterTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'email' => "$role@t.test", 'password' => 'password12', 'role' => $role, 'is_active' => true]);
    }

    private function order(User $u, string $inv, string $status, int $total, ?string $method, $at): Order
    {
        $o = Order::create(['invoice_no' => $inv, 'user_id' => $u->id, 'channel' => 'dine_in', 'status' => $status]);
        $o->forceFill(['total' => $total, 'payment_method' => $method, 'amount_paid' => $total, 'change_amount' => 0,
            'completed_at' => $status === 'selesai' ? $at : null])->save();

        return $o;
    }

    public function test_report_is_owner_only(): void
    {
        $staf = $this->user('staf');
        $this->actingAs($staf)->get('/laporan')->assertForbidden();
        $this->actingAs($staf)->get('/laporan/csv')->assertForbidden();
        $this->actingAs($this->user('owner'))->get('/laporan')->assertOk();
    }

    public function test_report_groups_by_day_and_filters_by_method_and_date(): void
    {
        $o = $this->user('owner');
        $this->order($o, 'A1', 'selesai', 30000, 'tunai', now());
        $this->order($o, 'A2', 'selesai', 20000, 'qris', now());
        $this->order($o, 'A3', 'dibatalkan', 77000, null, now());              // tidak dihitung
        $this->order($o, 'A4', 'selesai', 10000, 'tunai', now()->subDays(3));
        $this->order($o, 'A5', 'selesai', 5000, 'tunai', now()->subDays(60));  // di luar rentang default

        $this->actingAs($o)->get('/laporan')->assertOk()
            ->assertViewHas('sum', fn ($s) => $s['total'] === 60000 && $s['tunai'] === 40000 && $s['qris'] === 20000 && $s['transaksi'] === 3)
            ->assertViewHas('rows', fn ($r) => $r->count() === 2);

        $this->actingAs($o)->get('/laporan?metode=qris')
            ->assertViewHas('sum', fn ($s) => $s['total'] === 20000 && $s['transaksi'] === 1);

        $d = now()->subDays(3)->toDateString();
        $this->actingAs($o)->get("/laporan?dari={$d}&sampai={$d}")
            ->assertViewHas('sum', fn ($s) => $s['total'] === 10000);
    }

    public function test_report_validates_filters(): void
    {
        $o = $this->user('owner');
        $this->actingAs($o)->get('/laporan?dari=2026-12-10&sampai=2026-12-01')->assertSessionHasErrors('sampai');
        $this->actingAs($o)->get('/laporan?metode=bitcoin')->assertSessionHasErrors('metode');
        $this->actingAs($o)->get('/laporan?dari=kemarin')->assertSessionHasErrors('dari');
    }

    public function test_csv_export_contains_rows_and_total(): void
    {
        $o = $this->user('owner');
        $this->order($o, 'A1', 'selesai', 30000, 'tunai', now());
        $this->order($o, 'A2', 'selesai', 20000, 'qris', now());

        $res = $this->actingAs($o)->get('/laporan/csv');
        $res->assertOk()->assertHeader('content-disposition');
        $csv = $res->streamedContent();
        $this->assertStringContainsString('Tanggal;Transaksi;Tunai;QRIS;Total', $csv);
        $this->assertStringContainsString(now()->toDateString() . ';2;30000;20000;50000', $csv);
        $this->assertStringContainsString('TOTAL;2;30000;20000;50000', $csv);
    }

    public function test_print_view_renders(): void
    {
        $o = $this->user('owner');
        $this->order($o, 'A1', 'selesai', 30000, 'tunai', now());
        $this->actingAs($o)->get('/laporan/cetak')->assertOk()->assertSee('Simpan sebagai PDF')->assertSee('Rp 30.000');
    }

    public function test_order_list_search_filter_and_sort(): void
    {
        $o = $this->user('owner');
        $this->order($o, 'INV-AAA-0001', 'selesai', 10000, 'tunai', now());
        $this->order($o, 'INV-BBB-0002', 'selesai', 90000, 'qris', now());
        $this->order($o, 'INV-CCC-0003', 'pending', 50000, null, now());

        $this->actingAs($o)->get('/pesanan?q=BBB')->assertSee('INV-BBB-0002')->assertDontSee('INV-AAA-0001');
        $this->actingAs($o)->get('/pesanan?status=pending')->assertSee('INV-CCC-0003')->assertDontSee('INV-AAA-0001');
        $this->actingAs($o)->get('/pesanan?payment=qris')->assertSee('INV-BBB-0002')->assertDontSee('INV-CCC-0003');
        $this->actingAs($o)->get('/pesanan?sort=total')->assertSeeInOrder(['INV-BBB-0002', 'INV-CCC-0003', 'INV-AAA-0001']);
        $this->actingAs($o)->get('/pesanan?status=ngawur')->assertOk()->assertSee('INV-AAA-0001'); // nilai tidak valid diabaikan
    }
}
