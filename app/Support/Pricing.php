<?php

namespace App\Support;

class Pricing
{
    // Kemasan = persentase dari subtotal; take away ditambah biaya tetap
    public static function packaging(float $subtotal, string $orderType): float
    {
        $fee = $subtotal * config('shop.packaging_rate');
        if ($orderType === 'Takeaway') {
            $fee += config('shop.takeaway_extra');
        }
        return round($fee, 2);
    }
}
