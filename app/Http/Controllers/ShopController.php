<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Restaurant;
use App\Support\Cart;
use App\Support\Code;
use App\Support\Pricing;
use App\Support\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function type()
    {
        return view('shop.type');
    }

    public function setType(Request $request)
    {
        $d = $request->validate(['order_type' => 'required|in:Dine-In,Takeaway']);
        session(['order_type' => $d['order_type']]);
        return redirect()->route('shop.menu');
    }

    public function menu()
    {
        if (!session('order_type')) {
            return redirect()->route('shop.type');
        }
        $restaurants = Restaurant::with(['menus' => fn ($q) => $q->orderBy('menu_name'), 'menus.discount'])
            ->orderBy('restaurant_name')->orderBy('subzone')->get();
        $lines = Cart::lines();
        $subtotal = $lines->sum('total');
        $type = session('order_type');

        return view('shop.menu', [
            'restaurants' => $restaurants,
            'lines' => $lines,
            'locked' => Cart::restaurantId(),
            'subtotal' => $subtotal,
            'type' => $type,
            'packaging' => Pricing::packaging($subtotal, $type),
            'discount' => $lines->sum('discount'),
        ]);
    }

    public function cartAdd(Request $request)
    {
        $d = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,restaurant_id',
            'menu_id' => 'required|exists:menus,menu_id',
        ]);
        $rid = (int) $d['restaurant_id'];

        $offered = DB::table('restaurant_menu')
            ->where('restaurant_id', $rid)->where('menu_id', $d['menu_id'])->exists();
        if (!$offered) {
            return back()->with('err', 'Menu itu tidak tersedia di restoran ini.');
        }

        $locked = Cart::restaurantId();
        if ($locked !== null && $locked !== $rid) {
            return back()->with('err', 'Keranjang sudah berisi pesanan dari restoran lain. Kosongkan keranjang dulu untuk memesan dari restoran berbeda.');
        }

        Cart::add($rid, $d['menu_id']);
        return back();
    }

    public function cartItem(Request $request)
    {
        $d = $request->validate([
            'menu_id' => 'required|string',
            'op' => 'required|in:inc,dec,remove',
        ]);
        Cart::change($d['menu_id'], $d['op']);
        return back();
    }

    public function cartClear()
    {
        Cart::clear();
        return back();
    }

    public function checkout()
    {
        $lines = Cart::lines();
        if (!session('order_type') || $lines->isEmpty()) {
            return redirect()->route('shop.menu')->with('err', 'Pilih menu dulu sebelum lanjut.');
        }
        $type = session('order_type');
        $subtotal = $lines->sum('total');
        $packaging = Pricing::packaging($subtotal, $type);
        $restaurant = Restaurant::find(Cart::restaurantId());

        $discount = $lines->sum('discount');

        return view('shop.checkout', compact('lines', 'type', 'subtotal', 'packaging', 'discount', 'restaurant') + [
            'total' => max(0, round($subtotal + $packaging - $discount, 2)),
        ]);
    }

    public function order(Request $request)
    {
        $lines = Cart::lines();
        $type = session('order_type');
        $rid = Cart::restaurantId();
        if (!$type || !$rid || $lines->isEmpty()) {
            return redirect()->route('shop.menu')->with('err', 'Keranjang masih kosong.');
        }
        $d = $request->validate(['customer_name' => 'required|string|max:100']);

        $order = DB::transaction(function () use ($d, $lines, $type, $rid) {
            $customer = Customer::where('customer_name', $d['customer_name'])->first()
                ?? Customer::create([
                    'customer_id' => Code::next('C', 'customers', 'customer_id'),
                    'customer_name' => $d['customer_name'],
                ]);

            $subtotal = $lines->sum('total');
            $packaging = Pricing::packaging($subtotal, $type);
            $discount = $lines->sum('discount');

            $order = Order::create([
                'customer_id' => $customer->customer_id,
                'restaurant_id' => $rid,
                'discount_id' => Promo::mainId($lines),
                'order_placed_at' => now(),
                'order_type' => $type,
                'bill_subtotal' => $subtotal,
                'packaging_charges' => $packaging,
                'discount_amount' => $discount,
                'total' => max(0, round($subtotal + $packaging - $discount, 2)),
            ]);

            $order->menus()->attach(
                $lines->mapWithKeys(fn ($l) => [$l['menu']->menu_id => ['quantity' => $l['qty']]])->all()
            );

            return $order;
        });

        Cart::clear();
        session(['last_order' => $order->order_id]);
        return redirect()->route('shop.receipt', $order);
    }

    public function receipt(Order $order)
    {
        if ((int) session('last_order') !== (int) $order->order_id) {
            return redirect()->route('home');
        }
        $order->load('customer', 'restaurant', 'menus', 'discount');
        return view('shop.receipt', compact('order'));
    }
}
