@extends('layouts.app')
@section('title', 'Menu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Menu</h1>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">Tambah menu</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Nama menu</th><th class="num">Harga</th><th>Promo</th><th class="num">Tersedia di</th><th></th></tr></thead>
            <tbody>
            @forelse ($menus as $m)
                <tr>
                    <td>{{ $m->menu_id }}</td>
                    <td>{{ $m->menu_name }}</td>
                    <td class="num">{{ number_format($m->price, 2, ',', '.') }}</td>
                    <td>{{ $m->discount->discount_construct ?? '-' }}</td>
                    <td class="num">{{ $m->restaurants_count }} restoran</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.menus.edit', $m) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('admin.menus.destroy', $m) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus menu {{ $m->menu_name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada menu. Tambah menu atau isi data lewat seeder.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection
