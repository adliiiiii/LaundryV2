<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items')->when($request->search, fn ($q, $search) => $q->where(fn ($query) => $query->where('order_code', 'like', "%$search%")->orWhere('customer_name', 'like', "%$search%")))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $items = Item::with('category')->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))->orderBy('name')->get();

        $services = $items->map(fn (Item $item) => [
            'id' => $item->id,
            'name' => $item->name,
            'category' => $item->category->name,
            'price' => (float) $item->price,
            'unit' => $item->unit,
            'days' => $item->category->estimasi_hari,
        ])->values();

        return view('orders.create', [
            'items' => $items,
            'customers' => Customer::orderBy('name')->get(),
            'servicesJson' => $services->values(),
            'oldItemsJson' => collect(old('items', []))->map(fn ($item) => [
                'item_id' => data_get($item, 'item_id', ''),
                'qty' => data_get($item, 'qty', '1'),
            ])->values(),
        ]);
    }

    public function store(OrderRequest $request)
    {
        $data = $request->validated();
        $itemIds = collect($data['items'])->pluck('item_id');
        $items = Item::with('category')->whereIn('id', $itemIds)->where('is_active', true)->whereHas('category', fn ($query) => $query->where('is_active', true))->get()->keyBy('id');
        if ($items->count() !== $itemIds->unique()->count()) {
            return back()->withErrors(['items' => 'Item tidak tersedia atau nonaktif.'])->withInput();
        }

        $finish = collect($data['items'])->map(fn ($row) => Carbon::parse($data['entry_date'])->addDays($items[$row['item_id']]->category->estimasi_hari))->max();
        $order = DB::transaction(function () use ($data, $itemIds, $finish) {
            $items = Item::with('category')->whereIn('id', $itemIds)->where('is_active', true)
                ->whereHas('category', fn ($query) => $query->where('is_active', true))->lockForUpdate()->get()->keyBy('id');
            if ($items->count() !== $itemIds->unique()->count()) {
                throw new \RuntimeException('Item tidak tersedia atau nonaktif. Silakan ulangi pembuatan order.');
            }
            $order = Order::create([
                'order_code' => 'TEMP-'.bin2hex(random_bytes(8)), 'customer_name' => $data['customer_name'], 'customer_phone' => $data['customer_phone'],
                'total_price' => 0, 'entry_date' => $data['entry_date'], 'estimated_finish_date' => $finish, 'status' => 'diproses', 'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(), 'pickup_method' => $data['pickup_method'] ?? 'ambil_di_outlet',
                'payment_method' => $data['payment_method'] ?? null, 'payment_status' => $data['payment_status'] ?? 'belum_lunas',
                'paid_amount' => $data['paid_amount'] ?? 0,
            ]);
            $total = 0;
            foreach ($data['items'] as $row) {
                $item = $items[$row['item_id']];
                $qty = (float) $row['qty'];
                $subtotal = round((float) $item->price * $qty, 2);
                $order->items()->create(['item_id' => $item->id, 'item_name' => $item->name, 'item_price' => $item->price, 'qty' => $qty, 'unit' => $item->unit, 'subtotal' => $subtotal]);
                $total += $subtotal;
            }
            $order->update(['total_price' => $total, 'order_code' => sprintf('LDR-%s-%04d', Carbon::parse($data['entry_date'])->format('Ymd'), $order->id)]);
            ActivityLog::record(ActivityLog::ORDER_CREATED, 'Order '.$order->order_code.' dibuat.', $order);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order '.$order->order_code.' berhasil dibuat oleh '.auth()->user()->name.'.');
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function nota(Order $order)
    {
        $order->load('items');

        return view('orders.nota', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);
        $fromStatus = $order->status;

        $order->update($data);
        ActivityLog::record(ActivityLog::STATUS_UPDATED, 'Status diubah dari '.$fromStatus.' menjadi '.$order->status.'.', $order, $fromStatus);

        return back()->with('success', 'Status '.$order->order_code.' diubah dari '.ucfirst($fromStatus).' menjadi '.ucfirst($order->status).' oleh '.auth()->user()->name.'.');
    }
}
