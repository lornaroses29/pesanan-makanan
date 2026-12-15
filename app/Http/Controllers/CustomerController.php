<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Discount;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function type()
    {
        return view('customer.type', ['types' => Order::TYPES]);
    }

    public function menu(string $type)
    {
       
        if (session('order.type') !== $type) {
            session()->forget('order.cart');
        }
        session(['order.type' => $type]);

        $menuItems = MenuItem::orderBy('name')->get();

        return view('customer.menu', [
            'type'      => $type,
            'typeLabel' => Order::TYPES[$type],
            'menuItems' => $menuItems,
            'cart'      => session('order.cart', []),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'items'   => 'required|array',
            'items.*' => 'nullable|integer|min:0|max:99',
        ]);

        $cart = collect($data['items'])->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);

        if ($cart->isEmpty()) {
            return back()->withErrors('Pilih minimal satu menu.')->withInput();
        }


        $validIds = MenuItem::whereIn('item_id', $cart->keys())->pluck('item_id');
        if ($validIds->count() !== $cart->count()) {
            return back()->withErrors('Ada menu yang tidak valid. Silakan pilih ulang.');
        }

        session(['order.cart' => $cart->all()]);

        return redirect()->route('customer.review');
    }


    public function review()
    {
        $summary = $this->buildSummary();
        if (!$summary) {
            return redirect()->route('customer.type');
        }

        return view('customer.review', $summary);
    }


    public function store(Request $request)
    {
        $summary = $this->buildSummary();
        if (!$summary) {
            return redirect()->route('customer.type');
        }

  
        $customer = Customer::first();
        $discount = Discount::where('discount_id', 5)->first() 
                 ?? Discount::first();

        $restaurant = Restaurant::first();

        $order = DB::transaction(function () use ($summary, $customer, $discount, $restaurant) {
            $order = Order::create([
                'order_id'          => random_int(1000000000, 9999999999),
                'restaurant_id'     => $restaurant->restaurant_id,
                'customer_id'       => $customer->customer_id,
                'discount_id'       => $discount->discount_id,
                'order_type'        => $summary['type'],
                'order_placed_at'   => now(),
                'bill_subtotal'     => $summary['subtotal'],
                'packaging_charges' => $summary['packagingCharges'],
                'discount_amount'   => 0,
                'total'             => $summary['total'],
            ]);

            foreach ($summary['lines'] as $l) {
                $order->items()->create([
                    'order_id'   => $order->order_id,
                    'item_id'    => $l['item']->item_id,
                    'quantity'   => $l['qty'],
                    'item_price' => $l['item_price'],
                ]);
            }

            return $order;
        });

        session()->forget('order.cart');
        session(['order.last_id' => $order->order_id]);

        return redirect()->route('customer.receipt', $order->order_id);
    }

    public function receipt($orderId)
    {
        if ((string) session('order.last_id') !== (string) $orderId) {
            return redirect()->route('home');
        }

        $order = Order::with(['items.menuItem', 'restaurant', 'customer', 'discount'])
            ->where('order_id', $orderId)
            ->firstOrFail();

        return view('customer.receipt', compact('order'));
    }


    private function buildSummary(): ?array
    {
        $type = session('order.type');
        $cart = session('order.cart', []);

        if (!isset(Order::TYPES[$type]) || !$cart) {
            return null;
        }

        $items = MenuItem::whereIn('item_id', array_keys($cart))->get();

        if ($items->count() !== count($cart)) {
            session()->forget('order.cart');
            return null;
        }

        $lines = $items->map(function ($item) use ($cart) {
            $lastPrice = DB::table('order_items')
                ->where('item_id', $item->item_id)
                ->orderByDesc('order_id')
                ->value('item_price') ?? 0;

            $qty = $cart[$item->item_id];
            return [
                'item'       => $item,
                'qty'        => $qty,
                'item_price' => $lastPrice,
                'total'      => $lastPrice * $qty,
            ];
        })->all();

        $subtotal        = array_sum(array_column($lines, 'total'));
        $packagingCharges = $type === 'Takeaway' ? 10 : 0; 

        return [
            'type'             => $type,
            'typeLabel'        => Order::TYPES[$type],
            'lines'            => $lines,
            'subtotal'         => $subtotal,
            'packagingCharges' => $packagingCharges,
            'total'            => $subtotal + $packagingCharges,
        ];
    }
}
