<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->admin()->create();
        $this->category = Category::create([
            'category_name' => 'Grocery',
            'slug' => 'grocery',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_the_products_index(): void
    {
        Product::create([
            'category_id' => $this->category->id,
            'product_name' => '100 Salt',
            'sku' => 'SALT-100',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('100 Salt')
            ->assertSee('Grocery');
    }

    public function test_product_index_tolerates_malformed_filter_input(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.products.index', [
                'search' => ['unexpected'],
                'category' => [1],
                'status' => ['active'],
            ]))
            ->assertOk();
    }

    public function test_admin_can_view_the_product_forms(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'product_name' => 'Form Product',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Add product');

        $this->actingAs($this->admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Form Product');
    }

    public function test_admin_can_create_a_product(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'category_id' => $this->category->id,
                'product_name' => 'Sugar 1kg',
                'sku' => 'SUGAR-1',
                'description' => 'Refined sugar',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'product_name' => 'Sugar 1kg',
            'sku' => 'SUGAR-1',
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);
    }

    public function test_product_category_and_name_are_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'category_id' => '',
                'product_name' => '',
            ])
            ->assertSessionHasErrors(['category_id', 'product_name']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_sku_must_be_unique_when_provided(): void
    {
        Product::create([
            'category_id' => $this->category->id,
            'product_name' => 'Existing Product',
            'sku' => 'SAME-SKU',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'category_id' => $this->category->id,
                'product_name' => 'New Product',
                'sku' => 'SAME-SKU',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('sku');
    }

    public function test_admin_can_update_a_product(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'product_name' => 'Old Product',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $this->category->id,
                'product_name' => 'New Product',
                'sku' => 'NEW-SKU',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'product_name' => 'New Product',
            'sku' => 'NEW-SKU',
        ]);
    }

    public function test_admin_can_deactivate_a_product(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'product_name' => 'Active Product',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.products.toggle', $product))
            ->assertRedirect();

        $this->assertFalse($product->fresh()->is_active);
    }

    public function test_sales_user_cannot_manage_products(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get(route('admin.products.index'))
            ->assertForbidden();

        $this->actingAs($sales)
            ->post(route('admin.products.store'), [
                'category_id' => $this->category->id,
                'product_name' => 'Forbidden Product',
            ])
            ->assertForbidden();
    }
}
