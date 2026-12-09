<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh pesanan 14 hari terakhir supaya dashboard dan laporan ada isinya saat dikembangkan/didemokan.
 * Jalankan manual:  php artisan db:seed --class=DemoOrderSeeder
 * Aman dijalankan ulang (invoice yang sudah ada dilewati). Stok menu TIDAK diubah.
 */
class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('email', 'kasir@bututin.test')->first() ?? User::first();
        $menus = Menu::where('is_active', true)->get();

        if (! $kasir || $menus->isEmpty()) {
            $this->command?->warn('Jalankan dulu: php artisan db:seed (butuh user dan menu).');

            return;
        }

        mt_srand(42); // hasil sama setiap dijalankan

        for ($d = 13; $d >= 0; $d--) {
            $day = now()->subDays($d)->startOfDay();
            $count = mt_rand(8, 20);

            for ($n = 1; $n <= $count; $n++) {
                $invoice = 'INV-' . $day->format('Ymd') . '-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
                if (Order::where('invoice_no', $invoice)->exists()) {
                    continue;
                }

                $time = $day->copy()->setTime(mt_rand(9, 20), mt_rand(0, 59));
                $roll = mt_rand(1, 100);
                $status = $roll <= 85 ? 'selesai' : ($roll <= 92 ? 'dibatalkan' : ($d === 0 ? 'diproses' : 'selesai'));
                if ($d === 0 && $n > $count - 2) {
                    $status = 'pending'; // contoh antrean aktif hari ini
                }

                $order = Order::create([
                    'invoice_no' => $invoice,
                    'user_id' => $kasir->id,
                    'channel' => ['dine_in', 'takeaway', 'online', 'frozen'][mt_rand(0, 3)],
                    'status' => $status,
                ]);

                $total = 0;
                foreach ($menus->shuffle()->take(mt_rand(1, 4)) as $menu) {
                    $qty = mt_rand(1, 5);
                    $subtotal = $qty * $menu->price;
                    $order->items()->create([
                        'menu_id' => $menu->id, 'qty' => $qty, 'price' => $menu->price, 'subtotal' => $subtotal,
                    ]);
                    $total += $subtotal;
                }

                $data = ['total' => $total];
                if ($status === 'selesai') {
                    $method = mt_rand(1, 100) <= 62 ? 'tunai' : 'qris';
                    $paid = $method === 'qris' ? $total : (int) (ceil($total / 5000) * 5000);
                    $data += [
                        'payment_method' => $method, 'amount_paid' => $paid,
                        'change_amount' => $paid - $total, 'completed_at' => $time,
                    ];
                }

                $order->forceFill($data + ['created_at' => $time, 'updated_at' => $time])->save();
            }
        }
    }
}
