<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pesanan Makanan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #f5f6f8; }
        .topbar { background: #1f3a5f; }
        .topbar .nav-link { color: #c9d6e8; }
        .topbar .nav-link.active, .topbar .nav-link:hover { color: #fff; }
        .table th { white-space: nowrap; font-weight: 500; color: #5b6573; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .role-card { cursor: pointer; border: 1px solid #dde2ea; background: #fff; transition: box-shadow .15s, transform .15s; color: inherit; }
        .role-card:hover { box-shadow: 0 6px 18px rgba(31, 58, 95, .15); transform: translateY(-2px); color: inherit; }
        .sticky-cart { position: sticky; top: 1rem; }
    </style>
    @stack('head')
</head>
<body>
<nav class="navbar navbar-expand topbar mb-4 no-print">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="{{ route('home') }}">Pesanan Makanan</a>
        @if (request()->routeIs('admin.*') && session('is_admin'))
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Order</a>
                <a class="nav-link {{ request()->routeIs('admin.restaurants.*') ? 'active' : '' }}" href="{{ route('admin.restaurants.index') }}">Restoran</a>
                <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">Menu</a>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Keluar</button>
            </form>
        @endif
    </div>
</nav>
<main class="container pb-5">
    @if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @if (session('err'))<div class="alert alert-danger">{{ session('err') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
