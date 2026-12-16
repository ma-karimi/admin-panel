<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ImpersonatePermissionSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ImpersonateTest extends TestCase
{
    use RefreshDatabase;

    public function test_impersonate_permission_seeder_creates_permission_idempotently(): void
    {
        $this->seed(ImpersonatePermissionSeeder::class);
        $this->seed(ImpersonatePermissionSeeder::class);

        $this->assertSame(1, Permission::where('name', 'impersonate')->count());
        $this->assertDatabaseHas('permissions', [
            'name' => 'impersonate',
            'fa_name' => 'ورود از طرف کاربر (Impersonate)',
        ]);
    }

    public function test_user_without_impersonate_permission_cannot_impersonate_or_see_button(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(ImpersonatePermissionSeeder::class);

        $actor = User::factory()->create(['status' => true]);
        $actor->givePermissionTo('users.edit');
        $target = User::factory()->create(['status' => true]);

        $this->actingAs($actor)
            ->get(route('dashboard.users.index'))
            ->assertOk()
            ->assertDontSee(route('dashboard.users.impersonate', $target), false);

        $this->actingAs($actor)
            ->post(route('dashboard.users.impersonate', $target))
            ->assertForbidden();
    }

    public function test_user_with_impersonate_permission_can_impersonate_active_user_and_leave(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(ImpersonatePermissionSeeder::class);

        $impersonator = User::factory()->create(['name' => 'Support Lead', 'status' => true]);
        $impersonator->givePermissionTo(['impersonate', 'users.edit']);

        $target = User::factory()->create(['name' => 'Target Editor', 'status' => true]);

        $this->actingAs($impersonator)
            ->get(route('dashboard.users.index'))
            ->assertOk()
            ->assertSee(route('dashboard.users.impersonate', $target), false);

        $this->actingAs($impersonator)
            ->post(route('dashboard.users.impersonate', $target))
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($target);
        $this->assertSame($impersonator->id, session('impersonator_id'));
        $this->assertSame('Support Lead', session('impersonator_name'));

        $this->get('/home')
            ->assertOk()
            ->assertSee('Target Editor')
            ->assertSee('Support Lead')
            ->assertSee(route('dashboard.impersonate.leave'), false);

        $this->post(route('dashboard.impersonate.leave'))
            ->assertRedirect(route('dashboard.users.index'));

        $this->assertAuthenticatedAs($impersonator);
        $this->assertNull(session('impersonator_id'));
        $this->assertNull(session('impersonator_name'));
    }

    public function test_cannot_impersonate_inactive_user_or_leave_without_active_session(): void
    {
        $this->seed(ImpersonatePermissionSeeder::class);

        $impersonator = User::factory()->create(['status' => true]);
        $impersonator->givePermissionTo('impersonate');

        $inactive = User::factory()->create(['status' => false]);

        $this->actingAs($impersonator)
            ->post(route('dashboard.users.impersonate', $inactive))
            ->assertRedirect();

        $this->assertAuthenticatedAs($impersonator);
        $this->assertNull(session('impersonator_id'));

        $this->actingAs($impersonator)
            ->post(route('dashboard.impersonate.leave'))
            ->assertForbidden();
    }
}
