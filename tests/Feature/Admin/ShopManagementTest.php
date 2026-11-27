<?php

namespace Tests\Feature\Admin;

use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_view_the_shops_index(): void
    {
        Shop::create([
            'shop_name' => 'Apoorva Super Mart',
            'owner_name' => 'Apoorva',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.shops.index'))
            ->assertOk()
            ->assertSee('Apoorva Super Mart');
    }

    public function test_admin_can_view_the_shop_forms(): void
    {
        $shop = Shop::create([
            'shop_name' => 'Form Shop',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.shops.create'))
            ->assertOk()
            ->assertSee('Add shop');

        $this->actingAs($this->admin)
            ->get(route('admin.shops.edit', $shop))
            ->assertOk()
            ->assertSee('Form Shop');
    }

    public function test_admin_can_create_a_shop(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.shops.store'), [
                'shop_name' => 'Sri Lakshmi Stores',
                'owner_name' => 'Lakshmi',
                'mobile_number' => '9876543210',
                'whatsapp_number' => '9876543210',
                'address' => 'Theni',
                'catalog_mode' => 'selected',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.shops.index'));

        $this->assertDatabaseHas('shops', [
            'shop_name' => 'Sri Lakshmi Stores',
            'owner_name' => 'Lakshmi',
            'catalog_mode' => 'selected',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_an_all_products_shop_with_a_default_quantity_type(): void
    {
        $quantityType = QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.shops.store'), [
                'shop_name' => 'All Products Shop',
                'catalog_mode' => 'all',
                'default_quantity_type_id' => $quantityType->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.shops.index'));

        $this->assertDatabaseHas('shops', [
            'shop_name' => 'All Products Shop',
            'catalog_mode' => 'all',
            'default_quantity_type_id' => $quantityType->id,
            'is_active' => true,
        ]);
    }

    public function test_default_quantity_type_is_required_for_all_products_mode(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.shops.store'), [
                'shop_name' => 'All Products Shop',
                'catalog_mode' => 'all',
            ])
            ->assertSessionHasErrors('default_quantity_type_id');

        $this->assertDatabaseCount('shops', 0);
    }

    public function test_selected_products_mode_does_not_require_a_default_quantity_type(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.shops.store'), [
                'shop_name' => 'Selected Products Shop',
                'catalog_mode' => 'selected',
            ])
            ->assertRedirect(route('admin.shops.index'));

        $this->assertDatabaseHas('shops', [
            'shop_name' => 'Selected Products Shop',
            'catalog_mode' => 'selected',
            'default_quantity_type_id' => null,
        ]);
    }

    public function test_shop_name_is_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.shops.store'), [
                'shop_name' => '',
            ])
            ->assertSessionHasErrors('shop_name');

        $this->assertDatabaseCount('shops', 0);
    }

    public function test_admin_can_update_a_shop(): void
    {
        $shop = Shop::create([
            'shop_name' => 'Old Name',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.shops.update', $shop), [
                'shop_name' => 'New Name',
                'owner_name' => 'New Owner',
                'catalog_mode' => 'selected',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.shops.index'));

        $this->assertDatabaseHas('shops', [
            'id' => $shop->id,
            'shop_name' => 'New Name',
            'owner_name' => 'New Owner',
            'catalog_mode' => 'selected',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_deactivate_a_shop(): void
    {
        $shop = Shop::create([
            'shop_name' => 'Active Shop',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.shops.toggle', $shop))
            ->assertRedirect();

        $this->assertFalse($shop->fresh()->is_active);
    }

    public function test_sales_user_cannot_manage_shops(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get(route('admin.shops.index'))
            ->assertForbidden();

        $this->actingAs($sales)
            ->post(route('admin.shops.store'), ['shop_name' => 'Forbidden Shop'])
            ->assertForbidden();
    }
}
