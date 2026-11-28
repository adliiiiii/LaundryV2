@extends('layouts.app')
@section('title', 'Tambah kategori')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Tambah kategori</h1>
        <p class="page-sub">Buat kelompok layanan baru.</p>
    </div>
    <a class="btn btn-light" href="{{ route('categories.index') }}">← Kembali</a>
</div>

<div class="panel form-panel">
    <div class="panel-body">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            @include('categories._form')
        </form>
    </div>
</div>
@endsection
