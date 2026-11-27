<?php

namespace Tests\Feature\Admin;

use App\Models\QuantityType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuantityTypeManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_view_the_quantity_types_index(): void
    {
        QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.quantity-types.index'))
            ->assertOk()
            ->assertSee('Piece')
            ->assertSee('pc');
    }

    public function test_admin_can_view_the_quantity_type_forms(): void
    {
        $quantityType = QuantityType::create([
            'quantity_type_name' => 'Form Type',
            'abbreviation' => 'ft',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.quantity-types.create'))
            ->assertOk()
            ->assertSee('Add quantity type');

        $this->actingAs($this->admin)
            ->get(route('admin.quantity-types.edit', $quantityType))
            ->assertOk()
            ->assertSee('Form Type');
    }

    public function test_admin_can_create_a_quantity_type(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.quantity-types.store'), [
                'quantity_type_name' => 'Box',
                'abbreviation' => 'box',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.quantity-types.index'));

        $this->assertDatabaseHas('quantity_types', [
            'quantity_type_name' => 'Box',
            'abbreviation' => 'box',
            'is_active' => true,
        ]);
    }

    public function test_quantity_type_name_must_be_unique(): void
    {
        QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.quantity-types.store'), [
                'quantity_type_name' => 'Piece',
                'sort_order' => 1,
            ])
            ->assertSessionHasErrors('quantity_type_name');
    }

    public function test_admin_can_update_a_quantity_type(): void
    {
        $quantityType = QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.quantity-types.update', $quantityType), [
                'quantity_type_name' => 'Pieces',
                'abbreviation' => 'pcs',
                'sort_order' => 5,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.quantity-types.index'));

        $this->assertDatabaseHas('quantity_types', [
            'id' => $quantityType->id,
            'quantity_type_name' => 'Pieces',
            'abbreviation' => 'pcs',
            'sort_order' => 5,
        ]);
    }

    public function test_admin_can_deactivate_a_quantity_type(): void
    {
        $quantityType = QuantityType::create([
            'quantity_type_name' => 'Piece',
            'abbreviation' => 'pc',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.quantity-types.toggle', $quantityType))
            ->assertRedirect();

        $this->assertFalse($quantityType->fresh()->is_active);
    }

    public function test_sales_user_cannot_manage_quantity_types(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get(route('admin.quantity-types.index'))
            ->assertForbidden();
    }
}
