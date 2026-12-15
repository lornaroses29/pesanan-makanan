@php
    $m = $menu ?? null;
    $selected = old('restaurant_ids', $m ? $m->restaurants->pluck('restaurant_id')->all() : []);
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama menu</label>
        <input type="text" name="menu_name" class="form-control" value="{{ old('menu_name', $m->menu_name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga</label>
        <input type="number" min="0" name="price" class="form-control" value="{{ old('price', $m->price ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Promo menu</label>
        <select name="discount_id" class="form-select" required>
            @foreach ($discounts as $d)
                <option value="{{ $d->discount_id }}" @selected(old('discount_id', $m->discount_id ?? config('shop.default_discount_id')) === $d->discount_id)>{{ $d->discount_construct }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Tersedia di restoran</label>
        <div class="row g-2">
            @foreach ($restaurants as $r)
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="restaurant_ids[]" value="{{ $r->restaurant_id }}"
                               id="rr{{ $r->restaurant_id }}" @checked(in_array($r->restaurant_id, $selected))>
                        <label class="form-check-label" for="rr{{ $r->restaurant_id }}">{{ $r->restaurant_name }} ({{ $r->subzone }})</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
