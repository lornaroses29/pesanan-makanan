@extends('layouts.app')
@section('title', 'Tambah menu')
@section('content')
<h1 class="h4 mb-3">Tambah menu</h1>
<form method="POST" action="{{ route('admin.menus.store') }}" class="card card-body">
    @csrf
    @include('admin.menus._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan menu</button>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
