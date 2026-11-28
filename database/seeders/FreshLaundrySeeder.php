<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Maps the records from fresh_laundry.sql into the Laravel schema.
 * The source dump remains unchanged; this seeder is safe to run repeatedly.
 */
class FreshLaundrySeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            3 => ['name' => 'Budi Santoso', 'address' => 'Jl.Kenangan No.8', 'phone' => '083456789012'],
            4 => ['name' => 'Rina Febriani', 'address' => 'Jl.Anggrek No.10', 'phone' => '084567890123'],
            5 => ['name' => 'Dodi Pratama', 'address' => 'Jl.Flamboyan N0.7', 'phone' => '085678901234'],
        ];
        $customerMap = [];
        foreach ($customers as $sourceId => $data) {
            $customerMap[$sourceId] = Customer::updateOrCreate(['phone' => $data['phone']], $data)->id;
        }

        $employees = [
            11 => ['name' => 'Naufal Sayyidary', 'role' => 'superadmin', 'username' => 'naufal', 'phone' => '085117588384'],
            22 => ['name' => 'Hanifah Banin', 'role' => 'admin', 'username' => 'hanifah', 'phone' => '08998719753'],
            33 => ['name' => 'Jihan Syafiiqah', 'role' => 'kasir', 'username' => 'jihan', 'phone' => '085691414448'],
            44 => ['name' => 'Qonita Agnia', 'role' => 'pencuci', 'username' => 'qonita', 'phone' => '0895359842552'],
            55 => ['name' => 'Winda Febriani', 'role' => 'penyetrika', 'username' => 'winda', 'phone' => '085715938976'],
        ];
        $employeeMap = [];
        foreach ($employees as $sourceId => $data) {
            $user = User::updateOrCreate(['username' => $data['username']], [
                'name' => $data['name'],
                'email' => $data['username'].'@laundry.test',
                'role' => $data['role'],
                'password' => Hash::make('12345'),
            ]);
            $employeeMap[$sourceId] = $user->id;
        }

        $couriers = [
            10 => ['name' => 'Ahmad', 'phone' => '085712345678'],
            20 => ['name' => 'Faturahman', 'phone' => '085723456789'],
            30 => ['name' => 'Jaelani', 'phone' => '085734567890'],
            40 => ['name' => 'Nata', 'phone' => '0857456789012'],
        ];
        $courierMap = [];
        foreach ($couriers as $sourceId => $data) {
            $courierMap[$sourceId] = Courier::updateOrCreate(['phone' => $data['phone']], $data)->id;
        }

        $services = [
            1 => ['name' => 'Cuci Kering', 'price' => 7000, 'days' => 1, 'type' => 'kiloan', 'unit' => 'kg'],
            2 => ['name' => 'Cuci Setrika', 'price' => 10000, 'days' => 1, 'type' => 'kiloan', 'unit' => 'kg'],
            3 => ['name' => 'Cuci Express', 'price' => 15000, 'days' => 1, 'type' => 'kiloan', 'unit' => 'kg'],
            4 => ['name' => 'Setrika Saja', 'price' => 5000, 'days' => 1, 'type' => 'satuan', 'unit' => 'pcs'],
        ];
        $serviceMap = [];
        foreach ($services as $sourceId => $data) {
            $category = Category::updateOrCreate(['name' => ucfirst($data['type'])], [
                'type' => $data['type'], 'estimasi_hari' => $data['days'], 'is_active' => true,
            ]);
            $serviceMap[$sourceId] = Item::updateOrCreate(['category_id' => $category->id, 'name' => $data['name']], [
                'price' => $data['price'], 'unit' => $data['unit'], 'is_active' => true,
            ])->id;
        }

        $sourceTransaction = [
            'id' => 103, 'customer_id' => 5, 'employee_id' => 22, 'courier_id' => 20, 'service_id' => 1,
            'entry_date' => '2026-06-10', 'finish_date' => '2026-06-12', 'weight' => 3,
            'total' => 21000, 'laundry_status' => 'Selesai', 'courier_status' => 'Kurir Menuju Rumah',
            'pickup_method' => 'Kurir', 'delivery_fee' => 0,
        ];
        $order = Order::updateOrCreate(['order_code' => 'SQL-TRX-103'], [
            'customer_id' => $customerMap[$sourceTransaction['customer_id']],
            'created_by' => $employeeMap[$sourceTransaction['employee_id']],
            'courier_id' => $courierMap[$sourceTransaction['courier_id']],
            'customer_name' => $customers[$sourceTransaction['customer_id']]['name'],
            'customer_phone' => $customers[$sourceTransaction['customer_id']]['phone'],
            'total_price' => $sourceTransaction['total'],
            'entry_date' => $sourceTransaction['entry_date'],
            'estimated_finish_date' => $sourceTransaction['finish_date'],
            'status' => 'selesai',
            'pickup_method' => 'antar_ke_alamat',
            'delivery_status' => 'diantar',
            'delivery_fee' => $sourceTransaction['delivery_fee'],
            'payment_status' => 'lunas',
            'paid_amount' => $sourceTransaction['total'],
            'notes' => 'Diimpor dari transaksi #103 pada fresh_laundry.sql',
        ]);
        $item = Item::findOrFail($serviceMap[$sourceTransaction['service_id']]);
        $order->items()->updateOrCreate(['item_id' => $item->id], [
            'item_name' => $item->name, 'item_price' => $item->price, 'qty' => $sourceTransaction['weight'],
            'unit' => $item->unit, 'subtotal' => $sourceTransaction['total'],
        ]);
    }
}
