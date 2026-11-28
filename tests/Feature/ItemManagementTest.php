<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_unit_is_derived_from_category_on_create(): void
    {
        $category = Category::create([
            'name' => 'Kiloan',
            'type' => 'kiloan',
            'estimasi_hari' => 2,
            'is_active' => true,
        ]);

        $this->actingAs(User::factory()->create())->post(route('items.store'), [
            'category_id' => $category->id,
            'name' => 'Cuci setrika',
            'price' => 9000,
            'is_active' => '1',
        ])->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('items', [
            'category_id' => $category->id,
            'name' => 'Cuci setrika',
            'unit' => 'kg',
            'is_active' => true,
        ]);
    }

    public function test_authenticated_layout_uses_top_navbar(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertOk()
            ->assertSee('class="app-header"', false)
            ->assertDontSee('class="sidebar"', false);
    }

    public function test_unchecking_active_deactivates_item(): void
    {
        $category = Category::create([
            'name' => 'Satuan',
            'type' => 'satuan',
            'estimasi_hari' => 1,
            'is_active' => true,
        ]);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Bed cover',
            'price' => 25000,
            'unit' => 'pcs',
            'is_active' => true,
        ]);

        $this->actingAs(User::factory()->create())->put(route('items.update', $item), [
            'category_id' => $category->id,
            'name' => $item->name,
            'price' => $item->price,
        ])->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'is_active' => false,
        ]);
    }
}
