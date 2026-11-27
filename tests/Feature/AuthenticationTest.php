<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/order')->assertRedirect('/login');
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Sign in');
    }

    public function test_admin_can_login_and_is_redirected_to_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_sales_user_can_login_and_is_redirected_to_the_order_builder(): void
    {
        $sales = User::factory()->sales()->create([
            'email' => 'sales@example.test',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'sales@example.test',
            'password' => 'password',
        ])->assertRedirect(route('orders.create'));

        $this->assertAuthenticatedAs($sales);
    }

    public function test_sales_user_ignores_an_admin_intended_url_after_login(): void
    {
        User::factory()->sales()->create([
            'email' => 'sales@example.test',
            'password' => 'password',
        ]);

        $this->withSession(['url.intended' => route('admin.dashboard')])
            ->post('/login', [
                'email' => 'sales@example.test',
                'password' => 'password',
            ])
            ->assertRedirect(route('orders.create'));
    }

    public function test_authenticated_users_are_redirected_from_the_home_page(): void
    {
        $admin = User::factory()->admin()->create();
        $sales = User::factory()->sales()->create();

        $this->actingAs($admin)
            ->get('/')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($sales)
            ->get('/')
            ->assertRedirect(route('orders.create'));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->sales()->create([
            'email' => 'sales@example.test',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'sales@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_attempts_are_throttled(): void
    {
        RateLimiter::clear('sales@example.test|127.0.0.1');

        User::factory()->sales()->create([
            'email' => 'sales@example.test',
            'password' => 'password',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'sales@example.test',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'sales@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email'),
        );
    }

    public function test_sales_user_cannot_access_the_admin_panel(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($sales)
            ->get('/admin/shops')
            ->assertForbidden();
    }

    public function test_admin_can_view_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Quick actions');
    }

    public function test_admin_can_access_the_order_builder(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/order')
            ->assertOk()
            ->assertSee('Order Builder');
    }

    public function test_user_can_logout(): void
    {
        $sales = User::factory()->sales()->create();

        $this->actingAs($sales)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
