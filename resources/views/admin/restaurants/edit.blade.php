@extends('layouts.app')
@section('title', 'Ubah restoran')
@section('content')
<h1 class="h4 mb-3">Ubah restoran</h1>
<form method="POST" action="{{ route('admin.restaurants.update', $restaurant) }}" class="card card-body">
    @csrf @method('PUT')
    @include('admin.restaurants._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
