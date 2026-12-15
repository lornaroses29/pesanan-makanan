@extends('layouts.app')
@section('title', 'Struk pesanan')
@push('head')
<style>
    .receipt { max-width: 460px; margin: 0 auto; background: #fff; border: 1px dashed #9aa5b4; border-radius: 6px; padding: 1.5rem; }
    .receipt hr { border-top: 1px dashed #9aa5b4; opacity: 1; }
    @media print { body { background: #fff; } .no-print { display: none !important; } .receipt { border: 0; } }
</style>
@endpush
@section('content')
@include('shop._nav', ['back' => route('shop.menu')])
<div class="receipt">
    <div class="text-center">
        <div class="fw-bold fs-5">{{ $order->restaurant->restaurant_name }}</div>
        <div class="text-muted">{{ $order->restaurant->subzone }}</div>
        <div class="mt-2 fw-bold">STRUK PEMESANAN</div>
    </div>
    <hr>
    <div class="small">
        <div class="d-flex justify-content-between"><span>No. order</span><span>{{ $order->order_id }}</span></div>
        <div class="d-flex justify-content-between"><span>Waktu</span><span>{{ $order->order_placed_at->format('d/m/Y H:i') }}</span></div>
        <div class="d-flex justify-content-between"><span>Pemesan</span><span>{{ $order->customer->customer_name }}</span></div>
        <div class="d-flex justify-content-between"><span>Tipe</span><span>{{ $order->order_type === 'Takeaway' ? 'Take away' : 'Dine in' }}</span></div>
    </div>
    <hr>
    @foreach ($order->menus as $m)
        <div class="d-flex justify-content-between">
            <span>{{ $m->menu_name }}</span>
            <span class="num">{{ number_format($m->price * $m->pivot->quantity, 2, ',', '.') }}</span>
        </div>
        <div class="small text-muted mb-1">{{ $m->pivot->quantity }} &times; {{ number_format($m->price, 2, ',', '.') }}</div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between"><span>Subtotal</span><span class="num">{{ number_format($order->bill_subtotal, 2, ',', '.') }}</span></div>
    <div class="d-flex justify-content-between"><span>Biaya kemasan</span><span class="num">{{ number_format($order->packaging_charges, 2, ',', '.') }}</span></div>
    @if ($order->discount_amount > 0)
        <div class="d-flex justify-content-between"><span>Diskon ({{ $order->discount->discount_construct }})</span><span class="num">-{{ number_format($order->discount_amount, 2, ',', '.') }}</span></div>
    @endif
    <div class="d-flex justify-content-between fw-bold fs-5 mt-1"><span>TOTAL</span><span class="num">{{ number_format($order->total, 2, ',', '.') }}</span></div>
    <hr>
    <div class="text-center small text-muted">Terima kasih sudah memesan!</div>
</div>
<div class="d-flex justify-content-center gap-2 mt-3 no-print">
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak struk</button>
    <a href="{{ route('shop.menu') }}" class="btn btn-outline-secondary">Pesan lagi</a>
    <a href="{{ route('home') }}" class="btn btn-primary">Beranda</a>
</div>
@endsection
