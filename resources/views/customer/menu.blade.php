@extends('layouts.app')
@section('title', 'Pilih Menu')

@push('head')
<style>
    .resto .accordion-button { background: #fff; color: var(--ink); box-shadow: none; }
    .resto .accordion-button:not(.collapsed) { background: var(--accent-soft); }
    .resto.is-locked { opacity: .5; }
    .menu-row { display: grid; grid-template-columns: 1fr auto 6.5rem; gap: .75rem; align-items: center;
        padding: .75rem 1rem; border-top: 1px solid var(--line); }
    .stepper { display: inline-flex; align-items: center; gap: .25rem; }
    .stepper .qty { width: 3.25rem; text-align: center; }
    .stepper .step { width: 2.25rem; height: 2.25rem; padding: 0; line-height: 1; }
    .summary-bar { position: sticky; bottom: 0; background: #fff; border-top: 1px solid var(--line);
        margin: 1.5rem -.75rem 0; padding: .875rem .75rem; }
    @media (max-width: 575px) { .menu-row { grid-template-columns: 1fr auto; } .menu-row .line { grid-column: 1 / -1; text-align: right; } }
</style>
@endpush

@section('content')
@include('partials.nav', ['back' => route('customer.type')])

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Pilih menu</h1>
        <p class="text-muted-ink mb-0">Tipe pesanan: <strong>{{ $typeLabel }}</strong>. Satu pesanan hanya bisa dari satu restoran.</p>
    </div>
    <button type="button" id="clear" class="btn btn-outline-ink btn-sm">Kosongkan pesanan</button>
</div>

<form method="POST" action="{{ route('customer.update') }}" id="orderForm">
    @csrf
    <div class="accordion" id="restaurants">
        @foreach ($restaurants as $r)
            @php
                $hasCart = $r->menuItems->contains(fn ($m) => ($cart[$m->id] ?? 0) > 0);
            @endphp
            <div class="accordion-item resto mb-2 panel overflow-hidden" data-restaurant="{{ $r->id }}" data-packaging="{{ $r->packaging_fee }}" data-name="{{ $r->label }}">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $hasCart ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#r{{ $r->id }}">
                        <span class="me-auto">
                            <span class="fw-bold">{{ $r->name }}</span>
                            <span class="text-muted-ink"> – {{ $r->location }}</span>
                        </span>
                        <span class="badge text-bg-success me-2 resto-badge d-none"></span>
                        <span class="text-muted-ink small me-2">{{ $r->menuItems->count() }} menu</span>
                    </button>
                </h2>
                <div id="r{{ $r->id }}" class="accordion-collapse collapse {{ $hasCart ? 'show' : '' }}">
                    <div class="lock-note small text-muted-ink px-3 py-2 d-none">Kamu sudah memilih menu dari restoran lain. Kosongkan pesanan untuk pindah restoran.</div>
                    @foreach ($r->menuItems as $m)
                        <div class="menu-row" data-price="{{ $m->price }}" data-restaurant="{{ $r->id }}">
                            <div>
                                <div class="fw-medium">{{ $m->name }}</div>
                                <div class="text-muted-ink small num">{{ \App\Support\Money::rp($m->price) }}</div>
                            </div>
                            <div class="stepper">
                                <button type="button" class="btn btn-outline-ink step" data-d="-1" aria-label="Kurangi {{ $m->name }}">&minus;</button>
                                <input type="number" class="form-control form-control-sm qty num" name="items[{{ $m->id }}]"
                                       value="{{ old('items.' . $m->id, $cart[$m->id] ?? 0) }}" min="0" max="99" inputmode="numeric" aria-label="Jumlah {{ $m->name }}">
                                <button type="button" class="btn btn-outline-ink step" data-d="1" aria-label="Tambah {{ $m->name }}">+</button>
                            </div>
                            <div class="line fw-medium num text-end"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="summary-bar">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="me-auto">
                <div class="small text-muted-ink" id="sumResto">Belum ada menu dipilih</div>
                <div class="small text-muted-ink num">
                    Subtotal <span id="sumSub">Rp 0</span>
                    <span id="sumPackWrap" class="d-none"> · Kemasan <span id="sumPack"></span></span>
                </div>
                <div class="fw-bold fs-5 num">Total <span id="sumTotal">Rp 0</span></div>
            </div>
            <button type="submit" id="next" class="btn btn-accent px-4" disabled>Lanjut</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const takeAway = {{ $type === 'take_away' ? 'true' : 'false' }};
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const rows = [...document.querySelectorAll('.menu-row')];
    const sections = [...document.querySelectorAll('.resto')];

    function recalc() {
        let locked = null, subtotal = 0, count = 0;
        const perResto = {};
        rows.forEach(r => {
            const input = r.querySelector('.qty');
            let q = parseInt(input.value, 10);
            if (isNaN(q) || q < 0) q = 0;
            if (q > 99) q = 99;
            const price = +r.dataset.price;
            r.querySelector('.line').textContent = q ? fmt(q * price) : '';
            if (q > 0) {
                locked = r.dataset.restaurant;
                subtotal += q * price;
                count += q;
                perResto[locked] = (perResto[locked] || 0) + q;
            }
        });

        let packaging = 0, name = null;
        sections.forEach(s => {
            const off = locked !== null && s.dataset.restaurant !== locked;
            s.classList.toggle('is-locked', off);
            s.querySelector('.lock-note').classList.toggle('d-none', !off);
            s.querySelectorAll('.step, .qty').forEach(el => el.disabled = off);
            const badge = s.querySelector('.resto-badge');
            const n = perResto[s.dataset.restaurant] || 0;
            badge.textContent = n + ' dipilih';
            badge.classList.toggle('d-none', n === 0);
            if (s.dataset.restaurant === locked) {
                name = s.dataset.name;
                if (takeAway) packaging = +s.dataset.packaging;
            }
        });

        document.getElementById('sumResto').textContent = name ? 'Dari ' + name : 'Belum ada menu dipilih';
        document.getElementById('sumSub').textContent = fmt(subtotal);
        document.getElementById('sumPackWrap').classList.toggle('d-none', !(takeAway && count > 0));
        document.getElementById('sumPack').textContent = fmt(packaging);
        document.getElementById('sumTotal').textContent = fmt(subtotal + packaging);
        document.getElementById('next').disabled = count === 0;
    }

    rows.forEach(r => {
        const input = r.querySelector('.qty');
        r.querySelectorAll('.step').forEach(b => b.addEventListener('click', () => {
            const q = (parseInt(input.value, 10) || 0) + parseInt(b.dataset.d, 10);
            input.value = Math.max(0, Math.min(99, q));
            recalc();
        }));
        input.addEventListener('input', recalc);
    });
    document.getElementById('clear').addEventListener('click', () => {
        rows.forEach(r => r.querySelector('.qty').value = 0);
        recalc();
    });
    recalc();
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
