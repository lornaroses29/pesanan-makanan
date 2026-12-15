<?php

namespace App\Support;

use App\Models\Menu;

// Menghitung diskon per baris pesanan dari promo yang menempel di menu.
// Aturan dibaca dari teks tabel discounts:
//   "50% off upto Rs,100" -> persen, maksimal nominal tertentu
//   "Flat Rs,200 off"     -> potongan tetap (tidak melebihi total baris)
//   "Buy 1 Get 1"         -> setiap 2 porsi, 1 porsi gratis
//   "No Discount"         -> tanpa diskon
class Promo
{
    public static function lineDiscount(?string $construct, int $price, int $qty): float
    {
        $total = $price * $qty;
        $c = (string) $construct;

        if (preg_match('/(\d+)\s*%\s*off(?:\s*upto\s*Rs,?\s*(\d+))?/i', $c, $m)) {
            $d = $total * ((int) $m[1]) / 100;
            if (!empty($m[2])) {
                $d = min($d, (float) $m[2]);
            }
            return round(min($d, $total), 2);
        }
        if (preg_match('/flat\s*Rs,?\s*(\d+)\s*off/i', $c, $m)) {
            return round(min((float) $m[1], $total), 2);
        }
        if (preg_match('/buy\s*1\s*get\s*1/i', $c)) {
            return round(intdiv($qty, 2) * $price, 2);
        }
        return 0.0;
    }

    // Satu baris pesanan lengkap dengan total dan diskonnya
    public static function line(Menu $menu, int $qty): array
    {
        return [
            'menu' => $menu,
            'qty' => $qty,
            'total' => $menu->price * $qty,
            'discount' => self::lineDiscount($menu->discount->discount_construct ?? null, $menu->price, $qty),
        ];
    }

    // Promo dengan potongan terbesar dicatat sebagai diskon utama order
    public static function mainId($lines): string
    {
        $best = collect($lines)->sortByDesc('discount')->first();
        return ($best && $best['discount'] > 0) ? $best['menu']->discount_id : config('shop.default_discount_id');
    }
}
