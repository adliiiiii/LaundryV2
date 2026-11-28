@extends('layouts.app')
@section('title', 'Edit item')
@section('heading', 'Layanan & harga')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Master data</span>
        <h1>Edit item</h1>
        <p class="page-sub">Perbarui detail layanan dan harga.</p>
    </div>
    <a class="btn btn-light" href="{{ route('items.index') }}">← Kembali</a>
</div>

<div class="panel form-panel">
    <div class="panel-body">
        <form method="POST" action="{{ route('items.update', $item) }}">
            @csrf
            @method('PUT')
            @include('items._form')
        </form>
    </div>
</div>
@endsection
