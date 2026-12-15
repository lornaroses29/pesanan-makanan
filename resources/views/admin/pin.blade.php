@extends('layouts.app')
@section('title', 'Admin – Masukkan PIN')
@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="panel p-4 p-md-5" style="width: 100%; max-width: 380px;">

        {{-- Ikon kunci --}}
        <div class="text-center mb-4">
            <div style="display:inline-flex; align-items:center; justify-content:center;
                        width:64px; height:64px; border-radius:50%;
                        background: var(--accent-soft);">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                     fill="none" viewBox="0 0 24 24" stroke="var(--accent)" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
        </div>

        <h1 class="h5 fw-bold text-center mb-1">Halaman Admin</h1>
        <p class="text-muted-ink text-center mb-4" style="font-size:.875rem;">
            Masukkan PIN 6 digit untuk melanjutkan.
        </p>

        @if ($errors->has('pin'))
            <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:.875rem;">
                {{ $errors->first('pin') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pin.submit') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <input
                    id="pin"
                    type="password"
                    name="pin"
                    inputmode="numeric"
                    maxlength="6"
                    autofocus
                    required
                    placeholder="● ● ● ● ● ●"
                    class="form-control form-control-lg text-center num @error('pin') is-invalid @enderror"
                    style="letter-spacing: .4em; font-size: 1.5rem;"
                >
            </div>
            <button type="submit" class="btn btn-accent w-100">Masuk</button>
        </form>

    </div>
</div>

@endsection
