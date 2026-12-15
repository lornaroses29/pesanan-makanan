<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\KitchenLog;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Restaurant;
use App\Support\Code;
use App\Support\Pricing;
use App\Support\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:100',
            'restaurant_id' => 'required|exists:restaurants,restaurant_id',
            'order_type' => 'required|in:Dine-In,Takeaway',
            'order_placed_at' => 'required|date',
            'discount_id' => 'nullable|exists:discounts,discount_id',
            'packaging_charges' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|distinct|exists:menus,menu_id',
            'items.*.quantity' => 'required|integer|min:1',
            'order_ready_marked' => 'nullable|string|max:20',
            'customer_wait_time_minutes' => 'nullable|numeric|min:0',
        ];
    }

    private function formData(): array
    {
        return [
            'restaurants' => Restaurant::orderBy('restaurant_name')->orderBy('subzone')->get(),
            'menus' => Menu::with('restaurants')->orderBy('menu_name')->get(),
            'discounts' => Discount::orderBy('discount_id')->get(),
            'customers' => Customer::orderBy('customer_name')->get(),
        ];
    }

    private function save(Order $order, array $d): void
    {
        // Satu order hanya boleh berisi menu dari restoran yang dipilih
        $offered = DB::table('restaurant_menu')->where('restaurant_id', $d['restaurant_id'])->pluck('menu_id')->all();
        foreach ($d['items'] as $i) {
            if (!in_array($i['menu_id'], $offered, true)) {
                throw ValidationException::withMessages([
                    'items' => "Menu {$i['menu_id']} tidak tersedia di restoran yang dipilih.",
                ]);
            }
        }

        DB::transaction(function () use ($order, $d) {
            $customer = Customer::where('customer_name', $d['customer_name'])->first()
                ?? Customer::create([
                    'customer_id' => Code::next('C', 'customers', 'customer_id'),
                    'customer_name' => $d['customer_name'],
                ]);

            // Subtotal, diskon promo, dan total dihitung server dari data menu
            $menus = Menu::with('discount')->whereIn('menu_id', collect($d['items'])->pluck('menu_id'))->get()->keyBy('menu_id');
            $lines = collect($d['items'])->map(fn ($i) => Promo::line($menus[$i['menu_id']], (int) $i['quantity']));
            $subtotal = $lines->sum('total');
            $packaging = isset($d['packaging_charges'])
                ? (float) $d['packaging_charges']
                : Pricing::packaging($subtotal, $d['order_type']);
            if (blank($d['discount_id'] ?? null)) {
                // Otomatis: ikut promo yang menempel di tiap menu
                $discountId = Promo::mainId($lines);
                $discount = (float) $lines->sum('discount');
            } else {
                $discountId = $d['discount_id'];
                $discount = (float) ($d['discount_amount'] ?? 0);
            }

            $order->fill([
                'customer_id' => $customer->customer_id,
                'restaurant_id' => $d['restaurant_id'],
                'discount_id' => $discountId,
                'order_placed_at' => $d['order_placed_at'],
                'order_type' => $d['order_type'],
                'bill_subtotal' => $subtotal,
                'packaging_charges' => $packaging,
                'discount_amount' => $discount,
                'total' => max(0, round($subtotal + $packaging - $discount, 2)),
            ])->save();

            $order->menus()->sync(
                collect($d['items'])->mapWithKeys(fn ($i) => [$i['menu_id'] => ['quantity' => $i['quantity']]])->all()
            );

            if (filled($d['order_ready_marked'] ?? null) || filled($d['customer_wait_time_minutes'] ?? null)) {
                KitchenLog::updateOrCreate(['order_id' => $order->order_id], [
                    'order_ready_marked' => $d['order_ready_marked'] ?? null,
                    'customer_wait_time_minutes' => $d['customer_wait_time_minutes'] ?? null,
                ]);
            } else {
                KitchenLog::where('order_id', $order->order_id)->delete();
            }
        });
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $orders = Order::with('customer', 'restaurant')
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('order_id', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('customer_name', 'like', "%{$q}%"))
                    ->orWhereHas('restaurant', fn ($r) => $r->where('restaurant_name', 'like', "%{$q}%"));
            }))
            ->orderByDesc('order_placed_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'q'));
    }

    public function show(Order $order)
    {
        $order->load('customer', 'restaurant', 'discount', 'menus', 'kitchenLog');
        return view('admin.orders.show', compact('order'));
    }

    public function create()
    {
        return view('admin.orders.create', $this->formData());
    }

    public function store(Request $request)
    {
        $order = new Order();
        $this->save($order, $request->validate($this->rules()));
        return redirect()->route('admin.orders.show', $order)->with('ok', 'Order ditambahkan.');
    }

    public function edit(Order $order)
    {
        $order->load('customer', 'menus', 'kitchenLog');
        return view('admin.orders.edit', ['order' => $order] + $this->formData());
    }

    public function update(Request $request, Order $order)
    {
        $this->save($order, $request->validate($this->rules()));
        return redirect()->route('admin.orders.show', $order)->with('ok', 'Order diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete(); // order_items dan kitchen_logs ikut terhapus (cascade)
        return redirect()->route('admin.orders.index')->with('ok', 'Order dihapus.');
    }
}
