<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function form(Request $request)
    {
        if ($request->session()->get('is_admin')) {
            return redirect()->route('admin.orders.index');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['pin' => 'required|string']);

        if (hash_equals((string) config('shop.admin_pin'), (string) $request->input('pin'))) {
            $request->session()->regenerate();
            $request->session()->put('is_admin', true);
            return redirect()->route('admin.orders.index');
        }
        return back()->with('err', 'PIN salah.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        return redirect()->route('home');
    }
}
