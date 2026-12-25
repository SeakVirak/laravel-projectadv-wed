<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'developer@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Developer,
        ]);
    }

    public function test_login_screen_loads(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_user_can_authenticate_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'developer@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertTrue(auth()->check());
        $this->assertSame('developer@example.com', auth()->user()->email);
    }

    public function test_user_cannot_authenticate_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'developer@example.com',
            'password' => 'wrong',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertFalse(auth()->check());
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs($this->user);

        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));

        $this->assertFalse(auth()->check());
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
