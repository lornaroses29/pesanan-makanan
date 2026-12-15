@extends('layouts.app')
@section('title', 'Admin')
@section('content')
@include('partials.nav', ['back' => route('home')])
<div class="panel p-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h1 class="h3 fw-bold mb-0">Admin</h1>
        <form method="POST" action="{{ route('admin.pin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-ink btn-sm">Keluar</button>
        </form>
    </div>
    <p class="text-muted-ink mb-0">Halaman admin belum dibangun. Nanti di sini admin bisa mengelola restoran, menu, dan pesanan.</p>
</div>
@endsection
