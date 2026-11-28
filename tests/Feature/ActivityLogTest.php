<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_creation_logs_actor_and_status(): void
    {
        $user = User::factory()->create(['name' => 'Admin Utama']);
        $category = Category::create([
            'name' => 'Kiloan',
            'type' => 'kiloan',
            'estimasi_hari' => 2,
            'is_active' => true,
        ]);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Cuci setrika',
            'price' => 9000,
            'unit' => 'kg',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('orders.store'), [
            'customer_name' => 'Pelanggan Tes',
            'customer_phone' => '08123456789',
            'entry_date' => '2026-11-28',
            'items' => [['item_id' => (string) $item->id, 'qty' => '2']],
        ]);

        $response->assertRedirect();
        $order = Order::firstOrFail();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'user_name' => 'Admin Utama',
            'order_id' => $order->id,
            'order_code' => $order->order_code,
            'action' => ActivityLog::ORDER_CREATED,
            'status' => 'diproses',
        ]);
        $response->assertSessionHas('success', 'Order '.$order->order_code.' berhasil dibuat oleh Admin Utama.');
    }

    public function test_status_change_logs_previous_and_new_status(): void
    {
        $user = User::factory()->create(['name' => 'Kasir Satu']);
        $order = Order::create([
            'order_code' => 'LDR-20261128-0001',
            'customer_name' => 'Pelanggan Tes',
            'customer_phone' => '08123456789',
            'total_price' => 18000,
            'entry_date' => '2026-11-28',
            'estimated_finish_date' => '2026-11-30',
            'status' => 'diproses',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->patch(route('orders.status', $order), ['status' => 'selesai']);

        $response->assertRedirect();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'user_name' => 'Kasir Satu',
            'order_id' => $order->id,
            'action' => ActivityLog::STATUS_UPDATED,
            'from_status' => 'diproses',
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'selesai']);

        $this->actingAs($user)->get(route('aktivitas.index'))
            ->assertOk()
            ->assertSee('Riwayat aktivitas')
            ->assertSee('Kasir Satu');
    }
}
