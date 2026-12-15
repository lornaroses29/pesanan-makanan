@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="text-center my-5">
    <h1 class="h3 fw-bold">Selamat datang</h1>
    <p class="text-muted mb-0">Pilih peran untuk melanjutkan</p>
</div>
<div class="row g-4 justify-content-center">
    <div class="col-md-5">
        <a href="{{ route('shop.type') }}" class="card card-body text-decoration-none text-center h-100 role-card py-5">
            <div class="h4 mb-2">Customer</div>
            <div class="text-muted">Pesan makanan dari restoran</div>
        </a>
    </div>
    <div class="col-md-5">
        <a href="{{ route('admin.login') }}" class="card card-body text-decoration-none text-center h-100 role-card py-5">
            <div class="h4 mb-2">Admin</div>
            <div class="text-muted">Kelola order, restoran, dan menu</div>
        </a>
    </div>
</div>
@endsection
