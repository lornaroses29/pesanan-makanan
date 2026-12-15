@extends('layouts.app')
@section('title', 'Pilih tipe pesanan')
@section('content')
@include('shop._nav', ['back' => route('home')])
<h1 class="h4 mb-3">Mau makan di mana?</h1>
<form method="POST" action="{{ route('shop.type.set') }}" class="row g-4">
    @csrf
    <div class="col-md-6">
        <button type="submit" name="order_type" value="Dine-In" class="card card-body text-center w-100 h-100 role-card py-5">
            <span class="h4 mb-2">Dine in</span>
            <span class="text-muted">Makan di tempat</span>
        </button>
    </div>
    <div class="col-md-6">
        <button type="submit" name="order_type" value="Takeaway" class="card card-body text-center w-100 h-100 role-card py-5">
            <span class="h4 mb-2">Take away</span>
            <span class="text-muted">Dibawa pulang, ada tambahan biaya kemasan {{ number_format(config('shop.takeaway_extra'), 2, ',', '.') }}</span>
        </button>
    </div>
</form>
@endsection
