@extends('layouts.app')
@section('title', 'Ringkasan Pesanan')
@section('content')
@include('partials.nav', ['back' => route('customer.menu', $type)])

<h1 class="h3 fw-bold mb-1">Ringkasan pesanan</h1>
<p class="text-muted-ink mb-4">{{ $restaurant->label }} · {{ $typeLabel }}</p>

<div class="panel mb-3">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr class="text-muted-ink small">
                    <th class="ps-3">Menu</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end pe-3">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lines as $l)
                    <tr>
                        <td class="ps-3">{{ $l['item']->name }}</td>
                        <td class="text-end num">{{ \App\Support\Money::rp($l['item']->price) }}</td>
                        <td class="text-end num">{{ $l['qty'] }}</td>
                        <td class="text-end num pe-3">{{ \App\Support\Money::rp($l['total']) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end ps-3">Subtotal</td>
                    <td class="text-end num pe-3">{{ \App\Support\Money::rp($subtotal) }}</td>
                </tr>
                @if ($type === 'take_away')
                    <tr>
                        <td colspan="3" class="text-end ps-3">Biaya kemasan</td>
                        <td class="text-end num pe-3">{{ \App\Support\Money::rp($packagingFee) }}</td>
                    </tr>
                @endif
                <tr class="fw-bold">
                    <td colspan="3" class="text-end ps-3">Total</td>
                    <td class="text-end num pe-3">{{ \App\Support\Money::rp($total) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end">
    <a href="{{ route('customer.menu', $type) }}" class="btn btn-outline-ink">Ubah pesanan</a>
    <form method="POST" action="{{ route('customer.store') }}">
        @csrf
        <button class="btn btn-accent px-4">Konfirmasi pesanan</button>
    </form>
</div>
@endsection
