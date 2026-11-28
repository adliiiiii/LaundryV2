<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $order->order_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #17353b; --muted: #678086; --line: #dce9e7; --blue: #087580; }
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', Arial, sans-serif; font-size: 14px; max-width: 680px; margin: 32px auto; padding: 0 16px; color: var(--ink); }
        .receipt { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 34px; }
        .receipt-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid var(--ink); padding-bottom: 16px; margin-bottom: 18px; }
        .receipt-head h1 { font-size: 1.3rem; font-weight: 800; letter-spacing: -.03em; margin: 0; }
        .receipt-head .muted { color: var(--muted); font-size: .8rem; }
        .receipt-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; font-size: .84rem; color: #334155; margin-bottom: 18px; }
        .receipt-meta b { color: var(--ink); }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        th, td { padding: 9px 6px; border-bottom: 1px solid var(--line); text-align: left; }
        th { font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
        .right { text-align: right; }
        .receipt-total { display: flex; justify-content: space-between; font-size: 1.05rem; font-weight: 800; margin-top: 16px; padding-top: 14px; border-top: 2px solid var(--ink); }
        .receipt-foot { text-align: center; color: var(--muted); font-size: .78rem; margin-top: 36px; }
        .actions { max-width: 680px; margin: 0 auto 14px; display: flex; justify-content: flex-end; }
        .btn { background: var(--blue); color: #fff; border: 0; padding: 9px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: .85rem; }
        @media print {
            body { margin: 0; padding: 0; }
            .receipt { border: 0; padding: 0; border-radius: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<div class="actions"><button class="btn" onclick="window.print()">Cetak nota</button></div>
<div class="receipt">
    <div class="receipt-head">
        <div>
            <h1>Laundry Office</h1>
            <div class="muted">Nota transaksi</div>
        </div>
        <div class="right">
            <div class="muted">Kode order</div>
            <strong>{{ $order->order_code }}</strong>
        </div>
    </div>

    <div class="receipt-meta">
        <div><b>Pelanggan:</b> {{ $order->customer_name }}</div>
        <div><b>Telepon:</b> {{ $order->customer_phone }}</div>
        <div><b>Tanggal masuk:</b> {{ $order->entry_date->format('d/m/Y') }}</div>
        <div><b>Estimasi selesai:</b> {{ $order->estimated_finish_date->format('d/m/Y') }}</div>
    </div>

    <table>
        <thead><tr><th>Layanan</th><th class="right">Harga</th><th class="right">Qty</th><th class="right">Subtotal</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td class="right">Rp {{ number_format($item->item_price, 0, ',', '.') }}</td>
                    <td class="right">{{ $item->qty }} {{ $item->unit }}</td>
                    <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="receipt-total"><span>Total</span><span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>

    @if($order->notes)
        <p class="muted"><b>Catatan:</b> {{ $order->notes }}</p>
    @endif

    <p class="receipt-foot">Terima kasih telah menggunakan layanan kami.</p>
</div>
</body>
</html>
