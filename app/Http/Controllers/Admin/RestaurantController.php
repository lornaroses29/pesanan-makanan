<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    private function rules(): array
    {
        return [
            'restaurant_name' => 'required|string|max:100',
            'subzone' => 'required|string|max:100',
        ];
    }

    public function index()
    {
        $restaurants = Restaurant::withCount(['orders', 'menus'])
            ->orderBy('restaurant_name')->orderBy('subzone')->paginate(20);
        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function create()
    {
        return view('admin.restaurants.create');
    }

    public function store(Request $request)
    {
        Restaurant::create($request->validate($this->rules()));
        return redirect()->route('admin.restaurants.index')->with('ok', 'Restoran ditambahkan.');
    }

    public function edit(Restaurant $restaurant)
    {
        return view('admin.restaurants.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $restaurant->update($request->validate($this->rules()));
        return redirect()->route('admin.restaurants.index')->with('ok', 'Restoran diperbarui.');
    }

    public function destroy(Restaurant $restaurant)
    {
        try {
            $restaurant->delete();
        } catch (QueryException $e) {
            return back()->with('err', 'Restoran ini masih punya order, jadi tidak bisa dihapus.');
        }
        return redirect()->route('admin.restaurants.index')->with('ok', 'Restoran dihapus.');
    }
}
