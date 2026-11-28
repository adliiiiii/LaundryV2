@extends('layouts.app')
@section('title', 'Rekapan')
@section('heading', 'Rekapan & laporan')
@section('content')
<div class="page-head">
    <div>
        <span class="eyebrow">Laporan</span>
        <h1>Rekapan transaksi</h1>
        <p class="page-sub">Laporan order dan pendapatan per kategori.</p>
    </div>
    <a class="btn btn-success" href="{{ route('reports.export', request()->query()) }}">↓ Export ke Excel</a>
</div>

<div class="panel mb-3">
    <form class="table-toolbar align-items-end" method="GET">
        <div>
            <label class="form-label">Periode</label>
            <select name="type" class="form-select" id="periodType" style="min-width:160px">
                <option value="day" @selected($type === 'day')>Harian</option>
                <option value="week" @selected($type === 'week')>Mingguan</option>
                <option value="month" @selected($type === 'month')>Bulanan</option>
            </select>
        </div>
        <div class="period-field" data-period="day">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ request('date', today()->toDateString()) }}">
        </div>
        <div class="period-field" data-period="week">
            <label class="form-label">Minggu</label>
            <input type="week" name="week" class="form-control" value="{{ request('week', now()->format('o-\WW')) }}">
        </div>
        <div class="period-field" data-period="month">
            <label class="form-label">Bulan</label>
            <input type="month" name="month" class="form-control" value="{{ request('month', now()->format('Y-m')) }}">
        </div>
        <div>
            <button class="btn btn-primary">Tampilkan</button>
        </div>
    </form>
</div>

<div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
    <div class="stat-card">
        <div class="stat-top"><span>Total order</span><span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg></span></div>
        <div class="stat-value">{{ $orderTotal }}</div>
        <div class="stat-foot">{{ $from }} – {{ $to }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><span>Total pendapatan</span><span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M17 7.5C17 5.6 15 4 12 4S7 5.6 7 7.5 9 11 12 11s5 1.6 5 3.5S15 18 12 18s-5-1.6-5-3.5"/></svg></span></div>
        <div class="stat-value mono">Rp {{ number_format($revenueTotal, 0, ',', '.') }}</div>
        <div class="stat-foot">Akumulasi pendapatan periode</div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2>Rincian harian</h2></div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Tanggal</th><th>Jumlah order</th><th>Pendapatan</th><th>Detail kategori</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td class="cell-strong">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $row->jumlah_order }}</td>
                        <td class="mono">Rp {{ number_format($row->pendapatan, 0, ',', '.') }}</td>
                        <td>
                            @forelse($details[$row->tanggal] ?? [] as $detail)
                                <span class="badge-soft me-1">{{ $detail->kategori }}: Rp {{ number_format($detail->pendapatan, 0, ',', '.') }}</span>
                            @empty
                                -
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center cell-muted py-4">Belum ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ $orderTotal }}</th>
                    <th class="mono">Rp {{ number_format($revenueTotal, 0, ',', '.') }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const type = document.getElementById('periodType');

function fields() {
    document.querySelectorAll('.period-field').forEach((el) => {
        const active = el.dataset.period === type.value;
        el.style.display = active ? 'block' : 'none';
        el.querySelector('input').disabled = !active;
    });
}

type.addEventListener('change', fields);
fields();
</script>
@endpush
