@extends('layouts.app')
@section('title', 'Tambah restoran')
@section('content')
<h1 class="h4 mb-3">Tambah restoran</h1>
<form method="POST" action="{{ route('admin.restaurants.store') }}" class="card card-body">
    @csrf
    @include('admin.restaurants._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan restoran</button>
        <a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
