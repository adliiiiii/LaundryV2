<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyOrderSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->whereIn('role', ['admin', 'superadmin'])->first() ?? User::query()->first();
        abort_if(! $admin, 500, 'Jalankan DatabaseSeeder terlebih dahulu untuk membuat user.');

        $kiloan = Category::firstOrCreate(
            ['name' => 'Kiloan'],
            ['type' => 'kiloan', 'estimasi_hari' => 2, 'is_active' => true]
        );
        $satuan = Category::firstOrCreate(
            ['name' => 'Satuan'],
            ['type' => 'satuan', 'estimasi_hari' => 2, 'is_active' => true]
        );

        $serviceDefinitions = [
            ['category' => $kiloan, 'name' => 'Cuci Kering', 'price' => 7000, 'unit' => 'kg'],
            ['category' => $kiloan, 'name' => 'Cuci Setrika', 'price' => 9000, 'unit' => 'kg'],
            ['category' => $kiloan, 'name' => 'Cuci Express', 'price' => 15000, 'unit' => 'kg'],
            ['category' => $satuan, 'name' => 'Bed Cover', 'price' => 25000, 'unit' => 'pcs'],
            ['category' => $satuan, 'name' => 'Jaket', 'price' => 15000, 'unit' => 'pcs'],
            ['category' => $satuan, 'name' => 'Setrika Saja', 'price' => 5000, 'unit' => 'pcs'],
        ];

        $services = collect($serviceDefinitions)->map(function (array $definition) {
            return Item::updateOrCreate(
                ['category_id' => $definition['category']->id, 'name' => $definition['name']],
                ['price' => $definition['price'], 'unit' => $definition['unit'], 'is_active' => true]
            );
        })->values();

        $names = [
            'Aditya Nugraha', 'Bella Safitri', 'Cahyo Purnomo', 'Dinda Maharani', 'Erlangga Putra',
            'Fitri Handayani', 'Gilang Permana', 'Hana Nabila', 'Irfan Maulana', 'Jessica Wijaya',
            'Kurniawan Adi', 'Larasati Dewi', 'Miko Saputra', 'Oki Setiana', 'Prasetyo Aji',
            'Qanita Zahra', 'Salsabila Putri', 'Tommy Wijaya', 'Umar Faruq', 'Vicky Pratama',
            'Wulan Sari', 'Yoga Pratama', 'Zahra Amelia', 'Bagas Wicaksono', 'Clara Shinta',
            'Dimas Aryo', 'Elsa Maharani', 'Farhan Maulida', 'Gading Saputra', 'Hesti Purwanti',
            'Indra Gunawan', 'Jasmine Aulia', 'Kevin Hartono', 'Laila Nuraini', 'Mada Prasetya',
            'Nisa Fauziah', 'Oka Mahendra', 'Pandu Wibowo', 'Ratna Kumala', 'Satria Nugroho',
            'Tiara Anjani', 'Usman Hakim', 'Vania Lestari', 'Wisnu Aditya', 'Xena Maharani',
            'Yudi Hartanto', 'Zulfikar Ali', 'Anisa Rahma', 'Bayu Kurniawan', 'Cinta Ramadhani',
        ];

        $streets = [
            'Jl. Merdeka', 'Jl. Sudirman', 'Jl. Diponegoro', 'Jl. Gatot Subroto', 'Jl. Ahmad Yani',
            'Jl. Imam Bonjol', 'Jl. Pattimura', 'Jl. Cut Nyak Dien', 'Jl. Kartini', 'Jl. Sisingamangaraja',
            'Jl. Pahlawan', 'Jl. Veteran', 'Jl. Cendrawasih', 'Jl. Kenari', 'Jl. Mangga',
            'Jl. Rambutan', 'Jl. Durian', 'Jl. Salak', 'Jl. Pepaya', 'Jl. Semangka',
        ];

        $couriers = collect([
            ['name' => 'Ahmad', 'phone' => '085712345678'],
            ['name' => 'Faturahman', 'phone' => '085723456789'],
            ['name' => 'Jaelani', 'phone' => '085734567890'],
            ['name' => 'Nata', 'phone' => '085745678901'],
        ])->map(fn (array $data) => Courier::updateOrCreate(
            ['phone' => $data['phone']],
            ['name' => $data['name'], 'is_active' => true]
        ))->values();

        DB::transaction(function () use ($admin, $services, $names, $streets, $couriers) {
            Order::query()->where('notes', 'like', '[DUMMY]%')->delete();
            Customer::query()->where('notes', 'like', '[DUMMY]%')->whereDoesntHave('orders')->delete();

            $notesPool = [
                'Pisahkan pakaian putih.',
                'Noda di bagian lengan, mohon diperhatikan.',
                'Gunakan pewangi extra.',
                'Jangan dicampur dengan pakaian bayi.',
                'Ambil sore hari.',
                'Setrika dengan suhu sedang.',
            ];

            foreach ($names as $index => $name) {
                $i = $index + 1;
                $phone = '0812'.str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT);
                $customer = Customer::updateOrCreate(
                    ['phone' => $phone],
                    [
                        'name' => $name,
                        'address' => $streets[$index % count($streets)].' No. '.$i.', RT 0'.(($i % 5) + 1).'/RW 0'.(($i % 8) + 1),
                        'notes' => '[DUMMY] Pelanggan contoh untuk demo aplikasi.',
                    ]
                );

                $entryDate = Carbon::today()->subDays($i - 1);
                $pickupMethod = $i % 3 === 0 ? 'antar_ke_alamat' : 'ambil_di_outlet';
                $status = match (true) {
                    $i <= 15 => 'diproses',
                    $i <= 35 => 'selesai',
                    default => 'diambil',
                };

                $serviceCount = 1 + (($i - 1) % 3);
                $offset = (($i - 1) * 2) % $services->count();
                $selected = collect(range(0, $serviceCount - 1))
                    ->map(fn (int $step) => $services[($offset + $step) % $services->count()]);

                $items = $selected->values()->map(function (Item $item, int $itemIndex) use ($i) {
                    $qty = $item->unit === 'kg'
                        ? 1 + (($i + $itemIndex) % 12) + (($i % 2) * 0.5)
                        : 1 + (($i + $itemIndex) % 4);

                    return [
                        'item' => $item,
                        'qty' => $qty,
                        'subtotal' => round((float) $item->price * $qty, 2),
                    ];
                });

                $total = $items->sum('subtotal');
                $deliveryFee = $pickupMethod === 'antar_ke_alamat' ? ($i % 5) * 1000 : 0;
                $paymentStatus = $status === 'diproses'
                    ? ($i % 4 === 0 ? 'lunas' : 'belum_lunas')
                    : 'lunas';

                $deliveryStatus = match ($pickupMethod) {
                    'antar_ke_alamat' => match ($status) {
                        'diambil' => 'diterima',
                        'selesai' => 'diantar',
                        default => $i % 2 === 0 ? 'dijemput' : 'menunggu',
                    },
                    default => null,
                };

                $order = Order::create([
                    'customer_id' => $customer->id,
                    'created_by' => $admin->id,
                    'courier_id' => $pickupMethod === 'antar_ke_alamat' ? $couriers[$i % $couriers->count()]->id : null,
                    'order_code' => sprintf('LDR-%s-%04d', $entryDate->format('Ymd'), 5000 + $i),
                    'customer_name' => $customer->name,
                    'customer_phone' => $customer->phone,
                    'total_price' => $total,
                    'entry_date' => $entryDate->toDateString(),
                    'estimated_finish_date' => $entryDate->copy()->addDays($selected->max(fn (Item $item) => $item->category->estimasi_hari))->toDateString(),
                    'status' => $status,
                    'notes' => '[DUMMY] '.$notesPool[$index % count($notesPool)],
                    'pickup_method' => $pickupMethod,
                    'delivery_status' => $deliveryStatus,
                    'delivery_fee' => $deliveryFee,
                    'payment_method' => ['tunai', 'transfer', 'qris'][$i % 3],
                    'payment_status' => $paymentStatus,
                    'paid_amount' => $paymentStatus === 'lunas' ? $total + $deliveryFee : 0,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'item_id' => $item['item']->id,
                        'item_name' => $item['item']->name,
                        'item_price' => $item['item']->price,
                        'qty' => $item['qty'],
                        'unit' => $item['item']->unit,
                        'subtotal' => $item['subtotal'],
                    ]);
                }
            }
        });
    }
}
