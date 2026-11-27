<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_view_the_categories_index(): void
    {
        Category::create([
            'category_name' => 'Grocery',
            'slug' => 'grocery',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Grocery')
            ->assertSee('grocery');
    }

    public function test_admin_can_view_the_category_forms(): void
    {
        $category = Category::create([
            'category_name' => 'Form Category',
            'slug' => 'form-category',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Add category');

        $this->actingAs($this->admin)
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('Form Category');
    }

    public function test_admin_can_create_a_category_with_an_auto_generated_slug(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'category_name' => 'Snacks & Beverages',
                'description' => 'Drinks and snacks',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'category_name' => 'Snacks & Beverages',
            'slug' => 'snacks-beverages',
            'is_active' => true,
        ]);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::create([
            'category_name' => 'Grocery',
            'slug' => 'grocery',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'category_name' => 'Grocery',
                'sort_order' => 1,
            ])
            ->assertSessionHasErrors('category_name');
    }

    public function test_admin_can_update_a_category_and_regenerate_its_slug(): void
    {
        $category = Category::create([
            'category_name' => 'Old Category',
            'slug' => 'old-category',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), [
                'category_name' => 'New Category',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'category_name' => 'New Category',
            'slug' => 'new-category',
            'sort_order' => 3,
        ]);
    }

    public function test_admin_can_deactivate_a_category(): void
    {
        $category = Category::create([
            'category_name' => 'Grocery',
            'slug' => 'grocery',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.categories.toggle', $category))
            ->assertRedirect();

        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_sales_user_cannot_manage_categories(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }
}
