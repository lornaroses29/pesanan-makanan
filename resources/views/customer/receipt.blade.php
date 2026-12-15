@extends('layouts.app')
@section('title', 'Struk Pesanan')
@section('content')
@include('partials.nav', ['back' => route('customer.menu', $order->order_type)])

<div class="panel mx-auto p-4" style="max-width: 420px;">
    <div class="text-center mb-3">
        <div class="fw-bold fs-5">{{ $order->restaurant->name }}</div>
        <div class="text-muted-ink small">{{ $order->restaurant->location }}</div>
    </div>

    <div class="small text-muted-ink border-top border-bottom py-2 mb-3" style="border-style: dashed !important;">
        <div class="d-flex justify-content-between"><span>No. pesanan</span><span class="num">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span></div>
        <div class="d-flex justify-content-between"><span>Waktu</span><span class="num">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span></div>
        <div class="d-flex justify-content-between"><span>Tipe</span><span>{{ $order->type_label }}</span></div>
    </div>

    @foreach ($order->items as $i)
        <div class="mb-2">
            <div>{{ $i->menuItem->name }}</div>
            <div class="d-flex justify-content-between small text-muted-ink num">
                <span>{{ $i->quantity }} × {{ \App\Support\Money::rp($i->unit_price) }}</span>
                <span>{{ \App\Support\Money::rp($i->line_total) }}</span>
            </div>
        </div>
    @endforeach

    <div class="border-top pt-2 mt-3" style="border-style: dashed !important;">
        <div class="d-flex justify-content-between num"><span>Subtotal</span><span>{{ \App\Support\Money::rp($order->subtotal) }}</span></div>
        @if ($order->packaging_fee > 0)
            <div class="d-flex justify-content-between num"><span>Biaya kemasan</span><span>{{ \App\Support\Money::rp($order->packaging_fee) }}</span></div>
        @endif
        <div class="d-flex justify-content-between fw-bold fs-5 num mt-1"><span>Total</span><span>{{ \App\Support\Money::rp($order->total) }}</span></div>
    </div>

    <p class="text-center text-muted-ink small mt-4 mb-0">Terima kasih sudah memesan.</p>
</div>
@endsection
