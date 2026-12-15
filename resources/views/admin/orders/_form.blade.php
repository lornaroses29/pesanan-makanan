@php
    $o = $order ?? null;
    $rows = old('items', $o
        ? $o->menus->map(fn ($m) => ['menu_id' => $m->menu_id, 'quantity' => $m->pivot->quantity])->values()->all()
        : [['menu_id' => '', 'quantity' => 1]]);
    $placed = old('order_placed_at', $o ? $o->order_placed_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
@endphp

<h2 class="h6 mb-3">Data order</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama pelanggan</label>
        <input type="text" name="customer_name" list="cust-list" maxlength="100" class="form-control"
               value="{{ old('customer_name', $o->customer->customer_name ?? '') }}" required>
        <datalist id="cust-list">
            @foreach ($customers as $c)<option value="{{ $c->customer_name }}">@endforeach
        </datalist>
        <div class="form-text">Nama baru otomatis ditambahkan sebagai pelanggan baru.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Restoran</label>
        <select name="restaurant_id" id="restaurant_id" class="form-select" required>
            <option value="">Pilih restoran</option>
            @foreach ($restaurants as $r)
                <option value="{{ $r->restaurant_id }}" @selected(old('restaurant_id', $o->restaurant_id ?? '') == $r->restaurant_id)>{{ $r->restaurant_name }} ({{ $r->subzone }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tipe order</label>
        <select name="order_type" class="form-select" required>
            @foreach (['Dine-In' => 'Dine in', 'Takeaway' => 'Take away'] as $val => $label)
                <option value="{{ $val }}" @selected(old('order_type', $o->order_type ?? 'Dine-In') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Waktu order</label>
        <input type="datetime-local" name="order_placed_at" class="form-control" value="{{ $placed }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Diskon</label>
        <select name="discount_id" class="form-select">
            <option value="">Otomatis (dari promo menu)</option>
            @foreach ($discounts as $d)
                <option value="{{ $d->discount_id }}" @selected((string) old('discount_id', $o->discount_id ?? '') === $d->discount_id)>{{ $d->discount_construct }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Biaya kemasan</label>
        <input type="number" step="0.01" min="0" name="packaging_charges" class="form-control" value="{{ old('packaging_charges', $o->packaging_charges ?? '') }}">
        <div class="form-text">Kosongkan untuk dihitung otomatis ({{ config('shop.packaging_rate') * 100 }}% dari subtotal, take away ditambah {{ number_format(config('shop.takeaway_extra'), 2, ',', '.') }}).</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jumlah diskon</label>
        <input type="number" step="0.01" min="0" name="discount_amount" class="form-control" value="{{ old('discount_amount', $o->discount_amount ?? '') }}">
        <div class="form-text">Hanya dipakai kalau diskon dipilih manual. Pada mode otomatis, jumlah diskon dihitung dari promo menu.</div>
    </div>
</div>

<h2 class="h6 mt-4 mb-3">Item pesanan</h2>
<div id="item-rows">
    @foreach ($rows as $i => $row)
        @include('admin.orders._item_row', ['i' => $i, 'row' => $row, 'menus' => $menus])
    @endforeach
</div>
<button type="button" id="add-item" class="btn btn-sm btn-outline-secondary">Tambah item</button>
<div class="form-text">Menu yang bisa dipilih menyesuaikan restoran yang dipilih.</div>
<template id="item-tpl">
    @include('admin.orders._item_row', ['i' => '__i__', 'row' => ['menu_id' => '', 'quantity' => 1], 'menus' => $menus])
</template>

<h2 class="h6 mt-4 mb-3">Catatan dapur (opsional)</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Order ready marked</label>
        <input type="text" name="order_ready_marked" list="ready-list" maxlength="20" class="form-control" value="{{ old('order_ready_marked', $o->kitchenLog->order_ready_marked ?? '') }}">
        <datalist id="ready-list"><option value="Correctly"><option value="Incorrectly"><option value="Missed"></datalist>
    </div>
    <div class="col-md-6">
        <label class="form-label">Waktu tunggu pelanggan (menit)</label>
        <input type="number" step="0.01" min="0" name="customer_wait_time_minutes" class="form-control" value="{{ old('customer_wait_time_minutes', $o->kitchenLog->customer_wait_time_minutes ?? '') }}">
    </div>
</div>

<script>
    let nextRow = {{ count($rows) }};

    function filterMenus() {
        const rid = document.getElementById('restaurant_id').value;
        document.querySelectorAll('#item-rows select option[data-r]').forEach(function (opt) {
            const ok = !rid || opt.dataset.r.split(',').includes(rid);
            opt.disabled = !ok;
            opt.hidden = !ok;
            if (!ok && opt.selected) opt.parentElement.value = '';
        });
    }

    document.getElementById('restaurant_id').addEventListener('change', filterMenus);
    document.getElementById('add-item').addEventListener('click', function () {
        const html = document.getElementById('item-tpl').innerHTML.replaceAll('__i__', nextRow++);
        document.getElementById('item-rows').insertAdjacentHTML('beforeend', html);
        filterMenus();
    });
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('rm-item')) {
            if (document.querySelectorAll('#item-rows .item-row').length > 1) {
                e.target.closest('.item-row').remove();
            }
        }
    });
    filterMenus();
</script>
