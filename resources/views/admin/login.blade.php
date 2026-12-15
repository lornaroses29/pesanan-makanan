@extends('layouts.app')
@section('title', 'Masuk admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Beranda</a>
        <form method="POST" action="{{ route('admin.login.attempt') }}" class="card card-body">
            @csrf
            <h1 class="h5 mb-3">Masuk sebagai admin</h1>
            <label class="form-label">PIN</label>
            <input type="password" name="pin" inputmode="numeric" autocomplete="off" class="form-control" autofocus required>
            <button class="btn btn-primary mt-3">Masuk</button>
        </form>
    </div>
</div>
@endsection
