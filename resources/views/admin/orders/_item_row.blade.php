<div class="row g-2 mb-2 item-row">
    <div class="col-8">
        <select name="items[{{ $i }}][menu_id]" class="form-select" required>
            <option value="">Pilih menu</option>
            @foreach ($menus as $m)
                <option value="{{ $m->menu_id }}" data-r="{{ $m->restaurants->pluck('restaurant_id')->implode(',') }}" @selected($row['menu_id'] == $m->menu_id)>{{ $m->menu_name }} ({{ number_format($m->price, 0, ',', '.') }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-3">
        <input type="number" min="1" name="items[{{ $i }}][quantity]" class="form-control" value="{{ $row['quantity'] }}" required>
    </div>
    <div class="col-1">
        <button type="button" class="btn btn-outline-danger rm-item" aria-label="Hapus baris">&times;</button>
    </div>
</div>
