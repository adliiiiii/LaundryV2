@extends('layouts.app')
@section('title', 'Tambah item')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Tambah item</h1>
        <p class="page-sub">Tambahkan layanan baru beserta harganya.</p>
    </div>
    <a class="btn btn-light" href="{{ route('items.index') }}">← Kembali</a>
</div>

<div class="panel form-panel">
    <div class="panel-body">
        <form method="POST" action="{{ route('items.store') }}">
            @csrf
            @include('items._form')
        </form>
    </div>
</div>
@endsection
