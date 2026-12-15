@extends('layouts.app')
@section('title', 'Pilih menu')
@section('content')
@include('shop._nav', ['back' => route('shop.type')])
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Pilih menu</h1>
    <span class="badge text-bg-primary fs-6">{{ $type === 'Takeaway' ? 'Take away' : 'Dine in' }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        @if ($locked)
            <div class="alert alert-info py-2">Pesanan terkunci ke satu restoran. Menu restoran lain aktif lagi setelah keranjang dikosongkan.</div>
        @endif
        <div class="accordion" id="resto">
            @foreach ($restaurants as $r)
                @php
                    $isLocked = $locked && $locked != $r->restaurant_id;
                    $open = $locked && $locked == $r->restaurant_id;
                @endphp
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r{{ $r->restaurant_id }}" @disabled($isLocked)>
                            {{ $r->restaurant_name }}&nbsp;<span class="text-muted">({{ $r->subzone }})</span>
                            @if ($isLocked)<span class="badge text-bg-secondary ms-2">Terkunci</span>@endif
                        </button>
                    </h2>
                    <div id="r{{ $r->restaurant_id }}" class="accordion-collapse collapse {{ $open ? 'show' : '' }}">
                        <ul class="list-group list-group-flush">
                            @foreach ($r->menus as $m)
                                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <div>{{ $m->menu_name }}@if ($m->discount_id !== config('shop.default_discount_id')) <span class="badge text-bg-success ms-1">{{ $m->discount->discount_construct }}</span>@endif</div>
                                        <small class="text-muted">{{ number_format($m->price, 2, ',', '.') }}</small>
                                    </div>
                                    <form method="POST" action="{{ route('shop.cart.add') }}">
                                        @csrf
                                        <input type="hidden" name="restaurant_id" value="{{ $r->restaurant_id }}">
                                        <input type="hidden" name="menu_id" value="{{ $m->menu_id }}">
                                        <button class="btn btn-sm btn-outline-primary" @disabled($isLocked)>Tambah</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card sticky-cart">
            <div class="card-header bg-white fw-bold">Keranjang</div>
            @if ($lines->isEmpty())
                <div class="card-body text-muted">Keranjang masih kosong. Pilih menu dari restoran di sebelah kiri.</div>
            @else
                @php $lockedResto = $restaurants->firstWhere('restaurant_id', $locked); @endphp
                <div class="card-body pb-0 text-muted small">
                    {{ $lockedResto->restaurant_name }} ({{ $lockedResto->subzone }})
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($lines as $l)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>{{ $l['menu']->menu_name }}</span>
                                <span class="num">{{ number_format($l['total'], 2, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted">{{ number_format($l['menu']->price, 2, ',', '.') }} &times; {{ $l['qty'] }}@if ($l['discount'] > 0) <span class="text-success">&middot; hemat {{ number_format($l['discount'], 2, ',', '.') }}</span>@endif</small>
                                <form method="POST" action="{{ route('shop.cart.item') }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $l['menu']->menu_id }}">
                                    <div class="btn-group btn-group-sm">
                                        <button name="op" value="dec" class="btn btn-outline-secondary" aria-label="Kurangi">&minus;</button>
                                        <span class="btn btn-light disabled">{{ $l['qty'] }}</span>
                                        <button name="op" value="inc" class="btn btn-outline-secondary" aria-label="Tambah">+</button>
                                    </div>
                                    <button name="op" value="remove" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span class="num">{{ number_format($subtotal, 2, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between text-muted"><span>Kemasan{{ $type === 'Takeaway' ? ' (take away)' : '' }}</span><span class="num">{{ number_format($packaging, 2, ',', '.') }}</span></div>
                    @if ($discount > 0)
                        <div class="d-flex justify-content-between text-success"><span>Diskon promo</span><span class="num">-{{ number_format($discount, 2, ',', '.') }}</span></div>
                    @endif
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-1"><span>Total</span><span class="num">{{ number_format(max(0, $subtotal + $packaging - $discount), 2, ',', '.') }}</span></div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <form method="POST" action="{{ route('shop.cart.clear') }}">
                        @csrf
                        <button class="btn btn-outline-secondary">Kosongkan</button>
                    </form>
                    <a href="{{ route('shop.checkout') }}" class="btn btn-primary flex-grow-1">Lanjut ke ringkasan</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
