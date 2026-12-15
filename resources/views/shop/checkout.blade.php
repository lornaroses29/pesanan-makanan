@extends('layouts.app')
@section('title', 'Ringkasan pesanan')
@section('content')
@include('shop._nav', ['back' => route('shop.menu')])
<h1 class="h4 mb-3">Ringkasan pesanan</h1>

<div class="card mb-3">
    <div class="card-body pb-0">
        <div class="fw-bold">{{ $restaurant->restaurant_name }} <span class="text-muted fw-normal">({{ $restaurant->subzone }})</span></div>
        <div class="text-muted">{{ $type === 'Takeaway' ? 'Take away' : 'Dine in' }}</div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Menu</th><th class="num">Harga</th><th class="num">Jumlah</th><th class="num">Diskon</th><th class="num">Total</th></tr></thead>
            <tbody>
            @foreach ($lines as $l)
                <tr>
                    <td>{{ $l['menu']->menu_name }}
                        @if ($l['discount'] > 0)<div><span class="badge text-bg-success">{{ $l['menu']->discount->discount_construct }}</span></div>@endif
                    </td>
                    <td class="num">{{ number_format($l['menu']->price, 2, ',', '.') }}</td>
                    <td class="num">{{ $l['qty'] }}</td>
                    <td class="num">{{ $l['discount'] > 0 ? '-' . number_format($l['discount'], 2, ',', '.') : '-' }}</td>
                    <td class="num">{{ number_format($l['total'] - $l['discount'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="num">Subtotal</td><td class="num">{{ number_format($subtotal, 2, ',', '.') }}</td></tr>
                <tr><td colspan="4" class="num">Diskon promo</td><td class="num">-{{ number_format($discount, 2, ',', '.') }}</td></tr>
                <tr><td colspan="4" class="num">Biaya kemasan{{ $type === 'Takeaway' ? ' (take away)' : '' }}</td><td class="num">{{ number_format($packaging, 2, ',', '.') }}</td></tr>
                <tr class="fw-bold"><td colspan="4" class="num">Total</td><td class="num">{{ number_format($total, 2, ',', '.') }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>

<form method="POST" action="{{ route('shop.order') }}" class="card card-body">
    @csrf
    <label class="form-label">Nama pemesan</label>
    <input type="text" name="customer_name" maxlength="100" class="form-control" value="{{ old('customer_name') }}" required>
    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('shop.menu') }}" class="btn btn-outline-secondary">Ubah pesanan</a>
        <button class="btn btn-primary">Pesan sekarang</button>
    </div>
</form>
@endsection
