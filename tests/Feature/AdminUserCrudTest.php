<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_users_crud(): void
    {
        $this->get(route('dashboard.users.index'))->assertRedirect('/login');
        $this->get(route('dashboard.users.create'))->assertRedirect('/login');
        $this->post(route('dashboard.users.store'), [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_list_and_filter_users(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create(['name' => 'Admin User']);
        $admin->givePermissionTo(['user.create', 'users.edit', 'users.delete']);
        User::factory()->create([
            'name' => 'Ali Rezaei',
            'cellphone' => '09121112233',
            'title' => 'Senior Editor',
            'status' => true,
        ]);
        User::factory()->create([
            'name' => 'Inactive User',
            'cellphone' => '09129998877',
            'status' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.users.index'));
        $response->assertOk();
        $response->assertSee('Ali Rezaei');
        $response->assertSee('Inactive User');

        $filtered = $this->actingAs($admin)->get(route('dashboard.users.index', [
            'search' => '09121112233',
            'status' => '1',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Ali Rezaei');
        $filtered->assertDontSee('Inactive User');
    }

    public function test_authenticated_user_can_create_user_with_profile_fields(): void
    {
        $this->seed(PermissionSeeder::class);
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->givePermissionTo('user.create');
        $avatarFile = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $response = $this->actingAs($admin)->post(route('dashboard.users.store'), [
            'name' => 'Sara Ahmadi',
            'email' => 'sara@example.com',
            'cellphone' => '09123456789',
            'title' => 'Content Manager',
            'avatar' => $avatarFile,
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard.users.index'));
        $created = User::where('email', 'sara@example.com')->firstOrFail();
        $this->assertNotNull($created->avatar);
        $this->assertStringStartsWith('avatars/', $created->avatar);
        Storage::disk('public')->assertExists($created->avatar);
        $this->assertSame('09123456789', $created->cellphone);
        $this->assertSame('Content Manager', $created->title);
        $this->assertTrue($created->status);
    }

    public function test_authenticated_user_can_view_user(): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->givePermissionTo('users.edit');
        $target = User::factory()->create([
            'name' => 'Reza Karimi',
            'title' => 'Developer',
            'cellphone' => '09120001122',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.users.show', $target));
        $response->assertOk();
        $response->assertSee('Reza Karimi');
        $response->assertSee('Developer');
        $response->assertSee('09120001122');
    }

    public function test_authenticated_user_can_update_user_without_changing_password(): void
    {
        $this->seed(PermissionSeeder::class);
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->givePermissionTo('users.edit');
        $oldAvatar = UploadedFile::fake()->image('old.jpg')->store('avatars', 'public');
        $target = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'avatar' => $oldAvatar,
            'status' => true,
        ]);
        $originalPassword = $target->password;

        $newAvatar = UploadedFile::fake()->image('new.png', 200, 200);

        $response = $this->actingAs($admin)->put(route('dashboard.users.update', $target), [
            'name' => 'New Name',
            'email' => 'old@example.com',
            'cellphone' => '09351112233',
            'title' => 'Updated Title',
            'avatar' => $newAvatar,
            'status' => '0',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('dashboard.users.index'));
        $target->refresh();
        $this->assertSame('New Name', $target->name);
        $this->assertSame('09351112233', $target->cellphone);
        $this->assertSame('Updated Title', $target->title);
        $this->assertNotSame($oldAvatar, $target->avatar);
        Storage::disk('public')->assertMissing($oldAvatar);
        Storage::disk('public')->assertExists($target->avatar);
        $this->assertFalse($target->status);
        $this->assertSame($originalPassword, $target->password);
    }

    public function test_authenticated_user_can_delete_other_user_but_not_self(): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->givePermissionTo('users.delete');
        $other = User::factory()->create();

        $selfDelete = $this->actingAs($admin)->delete(route('dashboard.users.destroy', $admin));
        $selfDelete->assertRedirect(route('dashboard.users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $otherDelete = $this->actingAs($admin)->delete(route('dashboard.users.destroy', $other));
        $otherDelete->assertRedirect(route('dashboard.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }

    public function test_inactive_user_cannot_login_while_active_user_can(): void
    {
        $inactive = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'status' => false,
        ]);

        $inactiveResponse = $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'password123',
        ]);

        $inactiveResponse->assertSessionHasErrors([
            'email' => 'حساب کاربری شما غیرفعال است.',
        ]);
        $this->assertGuest();

        $active = User::factory()->create([
            'email' => 'active@example.com',
            'password' => 'password123',
            'status' => true,
        ]);

        $activeResponse = $this->post('/login', [
            'email' => $active->email,
            'password' => 'password123',
        ]);

        $activeResponse->assertRedirect('/home');
        $this->assertAuthenticatedAs($active);
    }

    public function test_regular_user_can_only_view_and_edit_self_without_user_permissions(): void
    {
        $this->seed(PermissionSeeder::class);

        $regular = User::factory()->create([
            'name' => 'Self User',
            'email' => 'self@example.com',
            'status' => true,
        ]);
        $other = User::factory()->create([
            'name' => 'Other User',
            'email' => 'other@example.com',
        ]);

        $this->actingAs($regular)
            ->get(route('dashboard.users.index'))
            ->assertOk()
            ->assertSee('Self User')
            ->assertDontSee('Other User');

        $this->actingAs($regular)
            ->get(route('dashboard.users.show', $regular))
            ->assertOk();
        $this->actingAs($regular)
            ->get(route('dashboard.users.show', $other))
            ->assertForbidden();

        $this->actingAs($regular)
            ->get(route('dashboard.users.edit', $regular))
            ->assertOk();
        $this->actingAs($regular)
            ->get(route('dashboard.users.edit', $other))
            ->assertForbidden();

        $this->actingAs($regular)
            ->put(route('dashboard.users.update', $regular), [
                'name' => 'Updated Self',
                'email' => 'self@example.com',
                'status' => '0',
            ])
            ->assertRedirect(route('dashboard.users.index'));

        $regular->refresh();
        $this->assertSame('Updated Self', $regular->name);
        $this->assertTrue($regular->status);

        $this->actingAs($regular)->get(route('dashboard.users.create'))->assertForbidden();
        $this->actingAs($regular)->post(route('dashboard.users.store'), [])->assertForbidden();
        $this->actingAs($regular)->delete(route('dashboard.users.destroy', $other))->assertForbidden();
    }
}
