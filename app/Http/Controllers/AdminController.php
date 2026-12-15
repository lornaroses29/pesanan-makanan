<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function correctPin(): string
    {
        return env('ADMIN_PIN', '123456');
    }

    public function pinForm()
    {
        return view('admin.pin');
    }

    public function pinSubmit(Request $request)
    {
        $request->validate(['pin' => 'required|digits:6']);

        if ($request->pin !== $this->correctPin()) {
            return back()->withErrors(['pin' => 'PIN salah. Coba lagi.'])->withInput();
        }

        session(['admin_authenticated' => true]);
        return redirect()->route('admin.index');
    }

    public function pinLogout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('admin.pin');
    }

    public function index()
    {
        if (!session('admin_authenticated')) {
            return redirect()->route('admin.pin');
        }
        return view('admin.index');
    }
}
