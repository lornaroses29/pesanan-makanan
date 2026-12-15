@extends('layouts.app')
@section('title', 'Ubah menu')
@section('content')
<h1 class="h4 mb-3">Ubah menu {{ $menu->menu_id }}</h1>
<form method="POST" action="{{ route('admin.menus.update', $menu) }}" class="card card-body">
    @csrf @method('PUT')
    @include('admin.menus._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
