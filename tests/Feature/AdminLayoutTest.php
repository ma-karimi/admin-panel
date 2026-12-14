<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_home(): void
    {
        $response = $this->get('/home');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_render_admin_dashboard_with_frest_layout(): void
    {
        $user = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
        ]);

        $response = $this->actingAs($user)->get('/home');

        $response->assertOk();
        $response->assertSee('layout-menu', false);
        $response->assertSee('layout-navbar', false);
        $response->assertSee('داشبورد');
        $response->assertSee('Test Admin');
    }
}
