@extends('layouts.app')
@section('title', 'Ringkasan')
@section('heading', 'Ringkasan')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Hari ini</span>
        <h1>Ringkasan laundry</h1>
        <p class="page-sub">Pantau order dan pekerjaan yang sedang berjalan.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('orders.create') }}">+ Order baru</a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span>Order hari ini</span>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg></span>
        </div>
        <div class="stat-value">{{ $todayOrders }}</div>
        <div class="stat-foot">Transaksi masuk hari ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Pendapatan hari ini</span>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M17 7.5C17 5.6 15 4 12 4S7 5.6 7 7.5 9 11 12 11s5 1.6 5 3.5S15 18 12 18s-5-1.6-5-3.5"/></svg></span>
        </div>
        <div class="stat-value mono">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
        <div class="stat-foot">Order selesai atau diambil</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Sedang diproses</span>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
        </div>
        <div class="stat-value">{{ $processingCount }}</div>
        <div class="stat-foot">Order dalam pengerjaan</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Selesai, belum diambil</span>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
        </div>
        <div class="stat-value">{{ $completedCount }}</div>
        <div class="stat-foot">Siap diambil pelanggan</div>
    </div>
</div>

<form class="d-flex flex-wrap gap-2 align-items-center mb-4" method="GET">
    <select name="period" class="form-select" style="max-width:180px">
        <option value="today" @selected($period === 'today')>Hari ini</option>
        <option value="week" @selected($period === 'week')>Minggu ini</option>
        <option value="month" @selected($period === 'month')>Bulan ini</option>
    </select>
    <button class="btn btn-outline-primary">Terapkan</button>
    <span class="small text-secondary">{{ $periodOrders }} order · Rp {{ number_format($periodRevenue, 0, ',', '.') }} pendapatan lunas</span>
</form>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="panel-head"><h2>Pendapatan 7 hari terakhir</h2></div>
            <div class="panel-body"><canvas id="revenueChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Order per status</h2></div>
            <div class="panel-body"><canvas id="statusChart" height="210"></canvas></div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2>Order terbaru</h2>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('orders.index') }}">Lihat semua</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Masuk</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td class="cell-strong">{{ $order->order_code }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="cell-muted">{{ $order->entry_date->format('d/m/Y') }}</td>
                        <td class="mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="status st-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center cell-muted py-4">Belum ada order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Pendapatan',
            data: @json($chartValues),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.12)',
            fill: true,
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: '#2563eb'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: '#eef2f9' } }, x: { grid: { display: false } } }
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: @json($statusLabels),
        datasets: [{ data: @json($statusValues), backgroundColor: ['#2563eb', '#60a5fa', '#cbd5e1'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }, cutout: '66%' }
});
</script>
@endpush
