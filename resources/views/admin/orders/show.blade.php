@extends('layouts.app')
@section('title', 'Order ' . $order->order_id)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Order {{ $order->order_id }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary">Ubah order</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <dl class="row mb-0">
                <dt class="col-5">Pelanggan</dt><dd class="col-7">{{ $order->customer->customer_name }} <span class="text-muted">({{ $order->customer_id }})</span></dd>
                <dt class="col-5">Restoran</dt><dd class="col-7">{{ $order->restaurant->restaurant_name }} ({{ $order->restaurant->subzone }})</dd>
                <dt class="col-5">Tipe order</dt><dd class="col-7">{{ $order->order_type }}</dd>
                <dt class="col-5">Waktu order</dt><dd class="col-7">{{ $order->order_placed_at->format('d/m/Y H:i') }}</dd>
                <dt class="col-5">Diskon</dt><dd class="col-7">{{ $order->discount->discount_construct }} <span class="text-muted">({{ $order->discount_id }})</span></dd>
                <dt class="col-5">Order ready marked</dt><dd class="col-7">{{ $order->kitchenLog->order_ready_marked ?? '-' }}</dd>
                <dt class="col-5">Waktu tunggu pelanggan</dt><dd class="col-7">{{ isset($order->kitchenLog->customer_wait_time_minutes) ? $order->kitchenLog->customer_wait_time_minutes . ' menit' : '-' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Item pesanan</div>
            <table class="table mb-0">
                <thead><tr><th>Menu</th><th class="num">Harga</th><th class="num">Jumlah</th><th class="num">Total</th></tr></thead>
                <tbody>
                @foreach ($order->menus as $m)
                    <tr>
                        <td>{{ $m->menu_name }}</td>
                        <td class="num">{{ number_format($m->price, 2, ',', '.') }}</td>
                        <td class="num">{{ $m->pivot->quantity }}</td>
                        <td class="num">{{ number_format($m->price * $m->pivot->quantity, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><td colspan="3" class="num">Subtotal</td><td class="num">{{ number_format($order->bill_subtotal, 2, ',', '.') }}</td></tr>
                    <tr><td colspan="3" class="num">Biaya kemasan</td><td class="num">{{ number_format($order->packaging_charges, 2, ',', '.') }}</td></tr>
                    <tr><td colspan="3" class="num">Diskon</td><td class="num">-{{ number_format($order->discount_amount, 2, ',', '.') }}</td></tr>
                    <tr class="fw-bold"><td colspan="3" class="num">Total</td><td class="num">{{ number_format($order->total, 2, ',', '.') }}</td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
