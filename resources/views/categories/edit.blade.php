@extends('layouts.app')
@section('title', 'Edit kategori')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Edit kategori</h1>
        <p class="page-sub">Perbarui detail kategori layanan.</p>
    </div>
    <a class="btn btn-light" href="{{ route('categories.index') }}">← Kembali</a>
</div>

<div class="panel form-panel">
    <div class="panel-body">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</div>
@endsection
