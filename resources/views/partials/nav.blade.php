{{-- Tombol Back (opsional) dan Home. Pakai: @include('partials.nav', ['back' => route(...)]) --}}
<div class="d-flex gap-2 mb-4">
    @isset($back)
        <a href="{{ $back }}" class="btn btn-outline-ink btn-sm">&larr; Back</a>
    @endisset
    <a href="{{ route('home') }}" class="btn btn-outline-ink btn-sm">Home</a>
</div>
