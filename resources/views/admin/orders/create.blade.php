@extends('layouts.app')
@section('title', 'Tambah order')
@section('content')
<h1 class="h4 mb-3">Tambah order</h1>
<form method="POST" action="{{ route('admin.orders.store') }}" class="card card-body">
    @csrf
    @include('admin.orders._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan order</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
