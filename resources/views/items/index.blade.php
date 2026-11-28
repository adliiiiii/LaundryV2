@extends('layouts.app')
@section('title', 'Item')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Item &amp; harga</h1>
        <p class="page-sub">Atur daftar layanan dan harga.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-light" href="{{ route('categories.index') }}">Kategori</a>
        <a class="btn btn-outline-primary" href="{{ route('orders.create') }}">+ Buat order</a>
        <a class="btn btn-primary" href="{{ route('items.create') }}">+ Tambah item</a>
    </div>
</div>

<div class="panel">
    <form class="table-toolbar" method="GET">
        <input name="search" class="form-control" placeholder="Cari nama item" value="{{ request('search') }}">
        <button class="btn btn-outline-primary">Cari</button>
        @if(request()->filled('search'))
            <a class="btn btn-light" href="{{ route('items.index') }}">Reset</a>
        @endif
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Unit</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="cell-strong">{{ $item->name }}</td>
                        <td class="cell-muted">{{ $item->category->name }}</td>
                        <td class="mono">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="cell-muted">{{ $item->unit }}</td>
                        <td><span class="status {{ $item->is_active ? 'st-aktif' : 'st-nonaktif' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('items.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('items.destroy', $item) }}" data-confirm="Item yang dihapus tidak dapat dikembalikan." data-confirm-title="Hapus item?" data-confirm-button="Ya, hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center cell-muted py-4">Belum ada item.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
