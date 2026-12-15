@extends('layouts.app')
@section('title', 'Ubah order')
@section('content')
<h1 class="h4 mb-3">Ubah order {{ $order->order_id }}</h1>
<form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card card-body">
    @csrf @method('PUT')
    @include('admin.orders._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
