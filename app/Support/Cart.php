<?php

namespace App\Support;

use App\Models\Menu;

// Keranjang disimpan di session: ['restaurant_id' => 123, 'items' => ['M001' => 2]]
class Cart
{
    private static function data(): array
    {
        return session('cart', ['restaurant_id' => null, 'items' => []]);
    }

    private static function put(array $d): void
    {
        if (!$d['items']) {
            $d['restaurant_id'] = null; // keranjang kosong: kunci restoran dibuka
        }
        session(['cart' => $d]);
    }

    public static function restaurantId(): ?int
    {
        $id = self::data()['restaurant_id'];
        return $id === null ? null : (int) $id;
    }

    public static function add(int $restaurantId, string $menuId): void
    {
        $d = self::data();
        $d['restaurant_id'] = $restaurantId;
        $d['items'][$menuId] = ($d['items'][$menuId] ?? 0) + 1;
        self::put($d);
    }

    public static function change(string $menuId, string $op): void
    {
        $d = self::data();
        if (!isset($d['items'][$menuId])) {
            return;
        }
        if ($op === 'inc') {
            $d['items'][$menuId]++;
        } elseif ($op === 'dec') {
            $d['items'][$menuId]--;
        } elseif ($op === 'remove') {
            $d['items'][$menuId] = 0;
        }
        if ($d['items'][$menuId] <= 0) {
            unset($d['items'][$menuId]);
        }
        self::put($d);
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }

    // Baris keranjang dengan harga dari database
    public static function lines()
    {
        $items = self::data()['items'];
        if (!$items) {
            return collect();
        }
        $menus = Menu::with('discount')->whereIn('menu_id', array_keys($items))->get()->keyBy('menu_id');

        return collect($items)
            ->filter(fn ($qty, $id) => $menus->has($id))
            ->map(fn ($qty, $id) => Promo::line($menus[$id], (int) $qty))
            ->values();
    }
}
