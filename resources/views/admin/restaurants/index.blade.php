@extends('layouts.app')
@section('title', 'Restoran')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Restoran</h1>
    <a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary">Tambah restoran</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Nama</th><th>Subzone</th><th class="num">Jumlah menu</th><th class="num">Jumlah order</th><th></th></tr></thead>
            <tbody>
            @forelse ($restaurants as $r)
                <tr>
                    <td>{{ $r->restaurant_id }}</td>
                    <td>{{ $r->restaurant_name }}</td>
                    <td>{{ $r->subzone }}</td>
                    <td class="num">{{ $r->menus_count }}</td>
                    <td class="num">{{ $r->orders_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.restaurants.edit', $r) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('admin.restaurants.destroy', $r) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus restoran {{ $r->restaurant_name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada restoran. Tambah restoran atau isi data lewat seeder.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $restaurants->links('pagination::bootstrap-5') }}</div>
@endsection
