@extends('layouts.app')
@section('title', 'Order')
@section('heading', 'Antrean order')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Transaksi</span>
        <h1>Antrean order</h1>
        <p class="page-sub">Semua transaksi laundry yang tercatat.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('orders.create') }}">+ Buat order</a>
</div>

<div class="panel">
    <form class="table-toolbar" method="GET">
        <input name="search" class="form-control" placeholder="Cari nama pelanggan atau kode order" value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:200px">
            <option value="">Semua status</option>
            @foreach(\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary">Filter</button>
        @if(request()->filled('search') || request()->filled('status'))
            <a class="btn btn-light" href="{{ route('orders.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Telepon</th><th>Masuk</th><th>Estimasi</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="cell-strong">{{ $order->order_code }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="cell-muted">{{ $order->customer_phone }}</td>
                        <td class="cell-muted">{{ $order->entry_date->format('d/m/Y') }}</td>
                        <td class="cell-muted">{{ $order->estimated_finish_date->format('d/m/Y') }}</td>
                        <td class="mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="status st-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center cell-muted py-4">Belum ada order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
