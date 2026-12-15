@extends('layouts.app')
@section('title', 'Order')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Order</h1>
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">Tambah order</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari ID order, nama pelanggan, atau nama restoran">
        <button class="btn btn-outline-secondary">Cari</button>
        @if ($q)<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID order</th><th>Waktu</th><th>Pelanggan</th><th>Restoran</th><th>Tipe</th>
                    <th class="num">Subtotal</th><th class="num">Kemasan</th><th class="num">Diskon</th><th class="num">Total</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_id }}</a></td>
                    <td class="text-nowrap">{{ $o->order_placed_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $o->customer->customer_name }}</td>
                    <td>{{ $o->restaurant->restaurant_name }} <span class="text-muted">({{ $o->restaurant->subzone }})</span></td>
                    <td>{{ $o->order_type }}</td>
                    <td class="num">{{ number_format($o->bill_subtotal, 2, ',', '.') }}</td>
                    <td class="num">{{ number_format($o->packaging_charges, 2, ',', '.') }}</td>
                    <td class="num">{{ number_format($o->discount_amount, 2, ',', '.') }}</td>
                    <td class="num fw-bold">{{ number_format($o->total, 2, ',', '.') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.orders.edit', $o) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('admin.orders.destroy', $o) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus order {{ $o->order_id }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center text-muted py-4">Belum ada order. Tambah order atau isi data lewat seeder.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
