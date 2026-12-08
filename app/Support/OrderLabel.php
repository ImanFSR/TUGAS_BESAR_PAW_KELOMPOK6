<?php

namespace App\Support;

/**
 * Label tampilan untuk pesanan (dipakai di view POS, antrean, dan struk).
 */
class OrderLabel
{
    public static function channel(string $value): string
    {
        return [
            'dine_in' => 'Dine-in',
            'takeaway' => 'Takeaway',
            'online' => 'Online',
            'frozen' => 'Frozen pack',
        ][$value] ?? $value;
    }

    public static function status(string $value): string
    {
        return [
            'pending' => 'Pending',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ][$value] ?? $value;
    }

    /** Kelas CSS badge di public/css/app.css */
    public static function badge(string $value): string
    {
        return [
            'pending' => 'b-pending',
            'diproses' => 'b-proses',
            'selesai' => 'b-selesai',
            'dibatalkan' => 'b-batal',
        ][$value] ?? '';
    }

    public static function payment(?string $value): string
    {
        return ['tunai' => 'Tunai', 'qris' => 'QRIS'][$value ?? ''] ?? '';
    }

    public static function rupiah(int|string|null $amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}
