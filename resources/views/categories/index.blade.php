@extends('layouts.app')
@section('title', 'Kategori')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Kategori</h1>
        <p class="page-sub">Kelompokkan layanan satuan dan kiloan.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-light" href="{{ route('items.index') }}">Item &amp; harga</a>
        <a class="btn btn-primary" href="{{ route('categories.create') }}">+ Tambah kategori</a>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Nama</th><th>Tipe</th><th>Estimasi default</th><th>Item</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="cell-strong">{{ $category->name }}</td>
                        <td class="cell-muted">{{ ucfirst($category->type) }}</td>
                        <td>{{ $category->estimasi_hari }} hari</td>
                        <td><span class="badge-soft">{{ $category->items_count }} item</span></td>
                        <td><span class="status {{ $category->is_active ? 'st-aktif' : 'st-nonaktif' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $category) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Kategori yang dihapus tidak dapat dikembalikan." data-confirm-title="Hapus kategori?" data-confirm-button="Ya, hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center cell-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
</div>
@endsection
