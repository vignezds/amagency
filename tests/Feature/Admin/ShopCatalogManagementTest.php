<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopCatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Shop $shop;

    private Category $category;

    private Product $product;

    private QuantityType $quantityType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->admin()->create();

        $this->shop = Shop::create([
            'shop_name' => 'Apoorva Super Mart',
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'category_name' => 'Grocery',
            'slug' => 'grocery',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'product_name' => '100 Salt',
            'sku' => 'SALT-100',
            'is_active' => true,
        ]);

        $this->quantityType = QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_the_shop_catalog(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.shops.catalog.index', $this->shop))
            ->assertOk()
            ->assertSee('Apoorva Super Mart')
            ->assertSee('100 Salt');
    }

    public function test_catalog_page_explains_all_products_mode(): void
    {
        $this->shop->update([
            'catalog_mode' => 'all',
            'default_quantity_type_id' => $this->quantityType->id,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.shops.catalog.index', $this->shop))
            ->assertOk()
            ->assertSee('All active products')
            ->assertSee('Automatic catalog')
            ->assertSee('Add a product override')
            ->assertSee('Product overrides');
    }

    public function test_admin_can_add_a_product_to_the_catalog(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.shops.catalog.store', $this->shop), [
                'product_id' => $this->product->id,
                'quantity_type_id' => $this->quantityType->id,
                'price' => '25.00',
                'sort_order' => 1,
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.shops.catalog.index', $this->shop));

        $this->assertDatabaseHas('shop_products', [
            'shop_id' => $this->shop->id,
            'product_id' => $this->product->id,
            'quantity_type_id' => $this->quantityType->id,
            'price' => 25.00,
            'is_available' => true,
        ]);
    }

    public function test_duplicate_product_in_the_same_shop_is_rejected(): void
    {
        ShopProduct::create([
            'shop_id' => $this->shop->id,
            'product_id' => $this->product->id,
            'quantity_type_id' => $this->quantityType->id,
            'is_available' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.shops.catalog.store', $this->shop), [
                'product_id' => $this->product->id,
                'quantity_type_id' => $this->quantityType->id,
                'sort_order' => 1,
                'is_available' => '1',
            ])
            ->assertSessionHasErrors('product_id');

        $this->assertDatabaseCount('shop_products', 1);
    }

    public function test_admin_can_update_catalog_entries(): void
    {
        $mapping = ShopProduct::create([
            'shop_id' => $this->shop->id,
            'product_id' => $this->product->id,
            'quantity_type_id' => $this->quantityType->id,
            'price' => 20.00,
            'sort_order' => 1,
            'is_available' => true,
        ]);

        $newQuantityType = QuantityType::create([
            'quantity_type_name' => 'Box',
            'abbreviation' => 'box',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.shops.catalog.update', $this->shop), [
                'mappings' => [
                    $mapping->id => [
                        'quantity_type_id' => $newQuantityType->id,
                        'price' => '30.50',
                        'sort_order' => 4,
                        'is_available' => '0',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.shops.catalog.index', $this->shop));

        $this->assertDatabaseHas('shop_products', [
            'id' => $mapping->id,
            'quantity_type_id' => $newQuantityType->id,
            'price' => 30.50,
            'sort_order' => 4,
            'is_available' => false,
        ]);
    }

    public function test_admin_can_remove_a_product_from_the_catalog(): void
    {
        $mapping = ShopProduct::create([
            'shop_id' => $this->shop->id,
            'product_id' => $this->product->id,
            'quantity_type_id' => $this->quantityType->id,
            'is_available' => true,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.shops.catalog.destroy', [$this->shop, $mapping]))
            ->assertRedirect(route('admin.shops.catalog.index', $this->shop));

        $this->assertDatabaseMissing('shop_products', ['id' => $mapping->id]);
    }

    public function test_a_mapping_from_another_shop_cannot_be_removed(): void
    {
        $otherShop = Shop::create([
            'shop_name' => 'Other Shop',
            'is_active' => true,
        ]);

        $otherMapping = ShopProduct::create([
            'shop_id' => $otherShop->id,
            'product_id' => $this->product->id,
            'quantity_type_id' => $this->quantityType->id,
            'is_available' => true,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.shops.catalog.destroy', [$this->shop, $otherMapping]))
            ->assertNotFound();

        $this->assertDatabaseHas('shop_products', ['id' => $otherMapping->id]);
    }

    public function test_sales_user_cannot_manage_the_catalog(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get(route('admin.shops.catalog.index', $this->shop))
            ->assertForbidden();

        $this->actingAs($sales)
            ->post(route('admin.shops.catalog.store', $this->shop), [
                'product_id' => $this->product->id,
                'quantity_type_id' => $this->quantityType->id,
                'sort_order' => 1,
            ])
            ->assertForbidden();
    }
}
