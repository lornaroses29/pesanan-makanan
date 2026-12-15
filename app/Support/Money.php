<?php

namespace App\Support;

class Money
{
    public static function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
