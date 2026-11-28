@extends('layouts.app')
@section('title', 'Order baru')
@section('heading', 'Buat order')
@section('content')
<div class="page-head order-heading">
    <div>
        <span class="eyebrow">Transaksi baru</span>
        <h1>Buat order laundry</h1>
        <p class="page-sub">Isi data pelanggan dan pilih layanan yang akan dikerjakan.</p>
    </div>
    <a class="btn btn-light" href="{{ route('orders.index') }}">← Kembali ke order</a>
</div>

@if($items->isEmpty())
    <div class="panel">
        <div class="empty">
            <div class="empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7 12 3 4 7l8 4 8-4Z"/><path d="M4 7v10l8 4 8-4V7"/><path d="M12 11v10"/></svg></div>
            <h3>Belum ada layanan aktif</h3>
            <p>Aktifkan kategori dan tambahkan item terlebih dahulu sebelum membuat order.</p>
            <a class="btn btn-primary" href="{{ route('items.create') }}">Tambah item layanan</a>
        </div>
    </div>
@else
<form method="POST" action="{{ route('orders.store') }}" id="orderForm">
    @csrf
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="card order-card mb-4">
                <div class="order-card-title">
                    <span class="step-number">1</span>
                    <div>
                        <h2 class="h6 fw-bold mb-1">Informasi pelanggan</h2>
                        <p class="text-secondary small mb-0">Data kontak untuk identitas order.</p>
                    </div>
                </div>
                <div class="row g-3 p-4 pt-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama pelanggan <span class="text-danger">*</span></label>
                        <input class="form-control" name="customer_name" list="customerList" value="{{ old('customer_name') }}" placeholder="Contoh: Siti Aminah" required autocomplete="name">
                        <datalist id="customerList">
                            @foreach($customers as $customer)
                                <option value="{{ $customer->name }}">{{ $customer->phone }}</option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                        <input class="form-control" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" required autocomplete="tel">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal masuk <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="entry_date" value="{{ old('entry_date', today()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Metode pengambilan</label>
                        <select name="pickup_method" class="form-select">
                            <option value="ambil_di_outlet" @selected(old('pickup_method') === 'ambil_di_outlet')>Ambil di outlet</option>
                            <option value="antar_ke_alamat" @selected(old('pickup_method') === 'antar_ke_alamat')>Antar ke alamat</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan <span class="text-secondary fw-normal">(opsional)</span></label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Contoh: noda di bagian lengan, pisahkan pakaian putih">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card order-card">
                <div class="order-card-title">
                    <span class="step-number">2</span>
                    <div class="flex-grow-1">
                        <h2 class="h6 fw-bold mb-1">Layanan yang dipesan</h2>
                        <p class="text-secondary small mb-0">Pilih layanan dan masukkan jumlah pcs atau berat kg.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addRow">+ Tambah layanan</button>
                </div>
                <div class="table-responsive px-3 pb-3">
                    <table class="table order-table mb-0">
                        <thead>
                            <tr><th style="min-width:260px">Layanan</th><th style="width:150px">Jumlah</th><th class="text-end" style="width:150px">Subtotal</th><th style="width:48px"></th></tr>
                        </thead>
                        <tbody id="itemRows"></tbody>
                    </table>
                    <div id="emptyRows" class="empty-items d-none">Pilih “Tambah layanan” untuk memasukkan layanan.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card order-summary">
                <div class="summary-top">
                    <div class="summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg></div>
                    <div>
                        <h2 class="h6 fw-bold mb-1">Ringkasan order</h2>
                        <p class="small">Total dihitung otomatis</p>
                    </div>
                </div>
                <div class="summary-body">
                    <div class="summary-line"><span>Jumlah layanan</span><strong id="serviceCount">0 layanan</strong></div>
                    <div class="summary-line align-items-start"><span>Estimasi selesai</span><strong class="text-end" id="estimate">Pilih layanan</strong></div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-semibold">Total pembayaran</span>
                        <strong class="total-price" id="total">Rp 0</strong>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitOrder">Simpan order</button>
                    <p class="text-secondary text-center small mt-3 mb-0">Kode order akan dibuat otomatis.</p>
                </div>
            </div>
        </div>
    </div>
</form>
@endif
@endsection

@push('scripts')
<script>
const services = {{ Illuminate\Support\Js::from($servicesJson) }};
let row = 0;

const money = (value) => 'Rp ' + Number(value).toLocaleString('id-ID', { maximumFractionDigits: 2 });

function addRow(selected = null, qty = '1') {
    const body = document.getElementById('itemRows');
    if (!body || !Array.isArray(services) || services.length === 0) return;
    const index = row++;
    const tr = document.createElement('tr');

    const serviceCell = document.createElement('td');
    const select = document.createElement('select');
    select.className = 'form-select item-select';
    select.name = `items[${index}][item_id]`;
    select.required = true;

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = 'Pilih layanan';
    select.appendChild(placeholder);

    services.forEach((service) => {
        const option = document.createElement('option');
        option.value = service.id;
        option.textContent = `${service.name} · ${service.category} · ${money(service.price)}/${service.unit}`;
        if (String(service.id) === String(selected)) option.selected = true;
        select.appendChild(option);
    });
    serviceCell.appendChild(select);

    const qtyCell = document.createElement('td');
    const input = document.createElement('input');
    input.className = 'form-control qty-input';
    input.name = `items[${index}][qty]`;
    input.type = 'number';
    input.min = '.01';
    input.step = '.01';
    input.value = qty;
    input.required = true;
    input.inputMode = 'decimal';
    qtyCell.appendChild(input);

    const subtotalCell = document.createElement('td');
    subtotalCell.className = 'line-total text-end text-nowrap';
    subtotalCell.textContent = money(0);

    const removeCell = document.createElement('td');
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'btn btn-sm btn-outline-danger remove-row';
    remove.setAttribute('aria-label', 'Hapus layanan');
    remove.textContent = '×';
    removeCell.appendChild(remove);

    tr.append(serviceCell, qtyCell, subtotalCell, removeCell);
    body.appendChild(tr);

    select.addEventListener('change', calculate);
    input.addEventListener('input', calculate);
    remove.addEventListener('click', () => {
        tr.remove();
        calculate();
    });
    calculate();
}

function calculate() {
    let total = 0;
    let days = 0;
    let count = 0;

    document.querySelectorAll('#itemRows tr').forEach((tr) => {
        const service = services.find((item) => String(item.id) === tr.querySelector('select').value);
        const qty = parseFloat(tr.querySelector('input').value) || 0;
        const subtotal = service ? service.price * qty : 0;
        total += subtotal;
        if (service) {
            days = Math.max(days, service.days);
            count++;
        }
        tr.querySelector('.line-total').textContent = money(subtotal);
    });

    document.getElementById('total').textContent = money(total);
    document.getElementById('serviceCount').textContent = `${count} layanan`;

    const date = document.querySelector('[name=entry_date]').value;
    document.getElementById('estimate').textContent = days && date
        ? new Date(new Date(date + 'T12:00:00').getTime() + days * 86400000).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
        : 'Pilih layanan';
}

document.getElementById('orderForm')?.addEventListener('click', (event) => {
    if (event.target.closest('#addRow')) {
        event.preventDefault();
        addRow();
    }
});
document.querySelector('[name=entry_date]')?.addEventListener('change', calculate);

const previousItems = {{ Illuminate\Support\Js::from($oldItemsJson) }};
if (previousItems.length) {
    previousItems.forEach((item) => addRow(item.item_id, item.qty));
} else {
    addRow();
}
</script>
@endpush
