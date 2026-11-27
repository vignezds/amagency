<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->sales()->create());
    }

    public function test_order_builder_lists_available_products_for_active_shops(): void
    {
        $shop = Shop::create([
            'shop_name' => 'Apoorva Super Mart',
            'is_active' => true,
        ]);

        $quantityType = $this->createQuantityType('Piece', 'pc');
        $product = $this->createProduct('100 Salt');

        ShopProduct::create([
            'shop_id' => $shop->id,
            'product_id' => $product->id,
            'quantity_type_id' => $quantityType->id,
            'price' => 25,
            'is_available' => true,
        ]);

        $this->get('/order')
            ->assertOk()
            ->assertSee('Apoorva Super Mart')
            ->assertSee('100 Salt')
            ->assertSee('Piece');
    }

    public function test_order_builder_excludes_inactive_shops_and_unavailable_products(): void
    {
        $activeShop = Shop::create([
            'shop_name' => 'Active Shop',
            'is_active' => true,
        ]);

        $inactiveShop = Shop::create([
            'shop_name' => 'Closed Shop',
            'is_active' => false,
        ]);

        $quantityType = $this->createQuantityType('Box', 'box');

        $availableProduct = $this->createProduct('Available Product');
        $unavailableProduct = $this->createProduct('Unavailable Product');
        $inactiveProduct = $this->createProduct('Inactive Product', false);

        ShopProduct::create([
            'shop_id' => $activeShop->id,
            'product_id' => $availableProduct->id,
            'quantity_type_id' => $quantityType->id,
            'price' => 50,
            'is_available' => true,
        ]);

        ShopProduct::create([
            'shop_id' => $activeShop->id,
            'product_id' => $unavailableProduct->id,
            'quantity_type_id' => $quantityType->id,
            'price' => 50,
            'is_available' => false,
        ]);

        ShopProduct::create([
            'shop_id' => $activeShop->id,
            'product_id' => $inactiveProduct->id,
            'quantity_type_id' => $quantityType->id,
            'price' => 50,
            'is_available' => true,
        ]);

        ShopProduct::create([
            'shop_id' => $inactiveShop->id,
            'product_id' => $availableProduct->id,
            'quantity_type_id' => $quantityType->id,
            'price' => 50,
            'is_available' => true,
        ]);

        $this->get('/order')
            ->assertOk()
            ->assertSee('Active Shop')
            ->assertSee('Available Product')
            ->assertDontSee('Closed Shop')
            ->assertDontSee('Unavailable Product')
            ->assertDontSee('Inactive Product');
    }

    public function test_all_products_mode_lists_every_active_product_with_the_default_quantity_type(): void
    {
        $quantityType = $this->createQuantityType('Piece', 'pc');

        $shop = Shop::create([
            'shop_name' => 'All Products Shop',
            'catalog_mode' => 'all',
            'default_quantity_type_id' => $quantityType->id,
            'is_active' => true,
        ]);

        $this->createProduct('Product A');
        $this->createProduct('Product B');
        $this->createProduct('Inactive Product', false);

        $catalog = $this->get('/order')
            ->assertOk()
            ->viewData('shopProducts')
            ->get($shop->id);

        $this->assertCount(2, $catalog);
        $this->assertEqualsCanonicalizing(['Product A', 'Product B'], $catalog->pluck('name')->all());
        $this->assertSame($quantityType->id, $catalog->firstWhere('name', 'Product A')['quantity_type_id']);
    }

    public function test_all_products_mode_applies_overrides_and_exclusions(): void
    {
        $defaultQuantityType = $this->createQuantityType('Piece', 'pc');
        $overrideQuantityType = $this->createQuantityType('Box', 'box');

        $shop = Shop::create([
            'shop_name' => 'All Products Shop',
            'catalog_mode' => 'all',
            'default_quantity_type_id' => $defaultQuantityType->id,
            'is_active' => true,
        ]);

        $overriddenProduct = $this->createProduct('Overridden Product');
        $excludedProduct = $this->createProduct('Excluded Product');
        $this->createProduct('Automatic Product');

        ShopProduct::create([
            'shop_id' => $shop->id,
            'product_id' => $overriddenProduct->id,
            'quantity_type_id' => $overrideQuantityType->id,
            'price' => 99,
            'sort_order' => 1,
            'is_available' => true,
        ]);

        ShopProduct::create([
            'shop_id' => $shop->id,
            'product_id' => $excludedProduct->id,
            'quantity_type_id' => $defaultQuantityType->id,
            'sort_order' => 2,
            'is_available' => false,
        ]);

        $catalog = $this->get('/order')
            ->assertOk()
            ->viewData('shopProducts')
            ->get($shop->id);

        $this->assertCount(2, $catalog);

        $overriddenEntry = $catalog->firstWhere('name', 'Overridden Product');
        $automaticEntry = $catalog->firstWhere('name', 'Automatic Product');

        $this->assertSame($overrideQuantityType->id, $overriddenEntry['quantity_type_id']);
        $this->assertEquals(99.00, (float) $overriddenEntry['price']);
        $this->assertSame($defaultQuantityType->id, $automaticEntry['quantity_type_id']);
        $this->assertNull($automaticEntry['price']);
        $this->assertNull($catalog->firstWhere('name', 'Excluded Product'));
    }

    public function test_all_products_mode_falls_back_to_the_first_active_quantity_type(): void
    {
        $quantityType = $this->createQuantityType('Piece', 'pc');

        $shop = Shop::create([
            'shop_name' => 'All Products Shop',
            'catalog_mode' => 'all',
            'is_active' => true,
        ]);

        $this->createProduct('Product A');

        $catalog = $this->get('/order')
            ->assertOk()
            ->viewData('shopProducts')
            ->get($shop->id);

        $this->assertSame($quantityType->id, $catalog->first()['quantity_type_id']);
    }

    private function createProduct(string $name, bool $isActive = true): Product
    {
        $category = Category::firstOrCreate(
            ['category_name' => 'Grocery'],
            ['slug' => 'grocery', 'is_active' => true],
        );

        return Product::create([
            'category_id' => $category->id,
            'product_name' => $name,
            'is_active' => $isActive,
        ]);
    }

    private function createQuantityType(string $name, string $abbreviation): QuantityType
    {
        return QuantityType::create([
            'quantity_type_name' => $name,
            'abbreviation' => $abbreviation,
            'is_active' => true,
        ]);
    }
}
