@extends('layouts.app')
@section('title', 'Jadwal selesai')
@section('heading', 'Jadwal selesai')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Operasional</span>
        <h1>Jadwal selesai</h1>
        <p class="page-sub">Order diproses diurutkan berdasarkan tanggal estimasi.</p>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Masuk</th><th>Estimasi selesai</th><th>Informasi</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php($days = now()->startOfDay()->diffInDays($order->estimated_finish_date->startOfDay(), false))
                    <tr>
                        <td class="cell-strong">{{ $order->order_code }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="cell-muted">{{ $order->entry_date->format('d/m/Y') }}</td>
                        <td class="cell-muted">{{ $order->estimated_finish_date->format('d/m/Y') }}</td>
                        <td>
                            @if($days < 0)
                                <span class="status st-diproses">Terlambat {{ abs($days) }} hari</span>
                            @elseif($days === 0)
                                <span class="status st-diproses">Jatuh tempo hari ini</span>
                            @else
                                <span class="status st-selesai">{{ $days }} hari lagi</span>
                            @endif
                        </td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center cell-muted py-4">Tidak ada order yang diproses.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
