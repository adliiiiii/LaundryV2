@extends('layouts.app')
@section('title', 'Aktivitas')
@section('heading', 'Aktivitas order')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Operasional</span>
        <h1>Aktivitas order</h1>
        <p class="page-sub">Pantau status pekerjaan dan proses pengambilan.</p>
    </div>
</div>

<div class="panel">
    <div class="table-toolbar justify-content-between">
        <div class="btn-group" role="group">
            <a class="btn btn-sm {{ $tab === 'diproses' ? 'btn-primary' : 'btn-light' }}" href="{{ route('aktivitas.index', ['tab' => 'diproses']) }}">Diproses</a>
            <a class="btn btn-sm {{ $tab === 'selesai' ? 'btn-primary' : 'btn-light' }}" href="{{ route('aktivitas.index', ['tab' => 'selesai']) }}">Selesai / Diambil</a>
        </div>
        <form class="d-flex gap-2" method="GET">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input name="search" class="form-control" placeholder="Cari pelanggan atau kode order" value="{{ request('search') }}">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Masuk</th><th>Estimasi</th><th>Total</th><th>Status</th><th class="text-end">Ubah status</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><a class="cell-strong" href="{{ route('orders.show', $order) }}">{{ $order->order_code }}</a></td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="cell-muted">{{ $order->entry_date->format('d/m/Y') }}</td>
                        <td class="cell-muted">{{ $order->estimated_finish_date->format('d/m/Y') }}</td>
                        <td class="mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="status st-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td class="text-end">
                            <form class="d-inline-flex gap-1 justify-content-end" method="POST" action="{{ route('orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width:130px">
                                    @foreach(\App\Models\Order::STATUSES as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center cell-muted py-4">Tidak ada order pada tab ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>

<div class="panel mt-4">
    <div class="panel-head"><h2>Riwayat aktivitas</h2></div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Waktu</th><th>Aksi</th><th>Order</th><th>Status</th><th>Oleh</th></tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="cell-muted">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge-soft">{{ $log->action === \App\Models\ActivityLog::ORDER_CREATED ? 'Order dibuat' : 'Status diubah' }}</span>
                            <div class="small text-secondary mt-1">{{ $log->description }}</div>
                        </td>
                        <td>
                            @if($log->order_id)
                                <a href="{{ route('orders.show', $log->order_id) }}">{{ $log->order_code }}</a>
                            @else
                                {{ $log->order_code ?? '-' }}
                            @endif
                        </td>
                        <td>
                            @if($log->from_status)
                                <span class="cell-muted">{{ ucfirst($log->from_status) }} → </span>
                            @endif
                            <span class="status st-{{ $log->status }}">{{ ucfirst($log->status ?? '-') }}</span>
                        </td>
                        <td>{{ $log->user_name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center cell-muted py-4">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
