<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Restaurant;
use App\Support\Code;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private function rules(): array
    {
        return [
            'menu_name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'discount_id' => 'required|exists:discounts,discount_id',
            'restaurant_ids' => 'nullable|array',
            'restaurant_ids.*' => 'exists:restaurants,restaurant_id',
        ];
    }

    public function index()
    {
        $menus = Menu::with('discount')->withCount('restaurants')->orderBy('menu_name')->paginate(25);
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create', [
            'discounts' => Discount::orderBy('discount_id')->get(),
            'restaurants' => Restaurant::orderBy('restaurant_name')->orderBy('subzone')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate($this->rules());
        $menu = Menu::create([
            'menu_id' => Code::next('M', 'menus', 'menu_id'),
            'menu_name' => $d['menu_name'],
            'price' => $d['price'],
            'discount_id' => $d['discount_id'],
        ]);
        $menu->restaurants()->sync($d['restaurant_ids'] ?? []);
        return redirect()->route('admin.menus.index')->with('ok', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('restaurants');
        return view('admin.menus.edit', [
            'menu' => $menu,
            'discounts' => Discount::orderBy('discount_id')->get(),
            'restaurants' => Restaurant::orderBy('restaurant_name')->orderBy('subzone')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $d = $request->validate($this->rules());
        $menu->update(['menu_name' => $d['menu_name'], 'price' => $d['price'], 'discount_id' => $d['discount_id']]);
        $menu->restaurants()->sync($d['restaurant_ids'] ?? []);
        return redirect()->route('admin.menus.index')->with('ok', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        try {
            $menu->delete();
        } catch (QueryException $e) {
            return back()->with('err', 'Menu ini sudah pernah dipesan, jadi tidak bisa dihapus.');
        }
        return redirect()->route('admin.menus.index')->with('ok', 'Menu dihapus.');
    }
}
