@php $r = $restaurant ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama restoran</label>
        <input type="text" name="restaurant_name" class="form-control" value="{{ old('restaurant_name', $r->restaurant_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Subzone</label>
        <input type="text" name="subzone" class="form-control" value="{{ old('subzone', $r->subzone ?? '') }}" required>
    </div>
</div>
