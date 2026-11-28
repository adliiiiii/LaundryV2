@extends('layouts.app')
@section('title', 'Detail order')
@section('heading', 'Detail order')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Detail transaksi</span>
        <h1>{{ $order->order_code }}</h1>
        <p class="page-sub">Dibuat {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-secondary" href="{{ route('orders.nota', $order) }}" target="_blank">Cetak nota</a>
        <a class="btn btn-light" href="{{ route('orders.index') }}">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="panel-head"><h2>Rincian layanan</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Nama</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="cell-strong">{{ $item->item_name }}</td>
                                <td class="cell-muted">Rp {{ number_format($item->item_price, 0, ',', '.') }}/{{ $item->unit }}</td>
                                <td>{{ rtrim(rtrim(number_format($item->qty, 2, ',', '.'), '0'), ',') }} {{ $item->unit }}</td>
                                <td class="text-end mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if($order->notes)
            <div class="panel">
                <div class="panel-head"><h2>Catatan</h2></div>
                <div class="panel-body">{{ $order->notes }}</div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="panel mb-3">
            <div class="panel-head"><h2>Informasi pelanggan</h2></div>
            <div class="panel-body">
                <div class="cell-strong">{{ $order->customer_name }}</div>
                <div class="text-secondary mb-3">{{ $order->customer_phone }}</div>
                <div class="d-flex justify-content-between py-2 border-top">
                    <span class="text-secondary">Masuk</span>
                    <strong>{{ $order->entry_date->format('d/m/Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-top">
                    <span class="text-secondary">Estimasi selesai</span>
                    <strong>{{ $order->estimated_finish_date->format('d/m/Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-top">
                    <span class="text-secondary">Status</span>
                    <span class="status st-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h2>Perbarui status</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ route('orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary w-100">Simpan status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
