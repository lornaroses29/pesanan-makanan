@extends('layouts.app')
@section('title', 'Pilih Tipe Pesanan')
@section('content')
@include('partials.nav', ['back' => route('home')])
<h1 class="h3 fw-bold mb-1">Makan di mana?</h1>
<p class="text-muted-ink mb-4">Pilih tipe pesanan. Take Away dikenakan biaya kemasan tambahan.</p>
<div class="row g-3">
    <div class="col-md-6">
        <a href="{{ route('customer.menu', 'dine_in') }}" class="panel choice h-100">
            <h2 class="h4">Dine In</h2>
            <p class="text-muted-ink mb-0">Makan di tempat, tanpa biaya kemasan.</p>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('customer.menu', 'take_away') }}" class="panel choice h-100">
            <h2 class="h4">Take Away</h2>
            <p class="text-muted-ink mb-0">Dibawa pulang, ditambah biaya kemasan per pesanan.</p>
        </a>
    </div>
</div>
@endsection
