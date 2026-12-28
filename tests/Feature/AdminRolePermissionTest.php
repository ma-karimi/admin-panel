<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_role_and_fa_name_columns_exist_from_migrations(): void
    {
        $superAdminRole = Role::where('name', 'super-admin')->first();

        $this->assertNotNull($superAdminRole);
        $this->assertSame('سوپر ادمین', $superAdminRole->fa_name);
    }

    public function test_super_admin_has_access_to_everything_via_gate(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $regularUser = User::factory()->create();

        $this->assertTrue(Gate::forUser($superAdmin)->allows('manage-anything'));
        $this->assertTrue($superAdmin->can('non-existent-permission'));
        $this->assertFalse(Gate::forUser($regularUser)->allows('manage-anything'));
    }

    public function test_only_super_admin_can_access_roles_and_permissions_crud(): void
    {
        $regularUser = User::factory()->create();
        $perm = Permission::create(['name' => 'permission', 'fa_name' => 'تخصیص دسترسی']);
        $regularUser->givePermissionTo($perm);

        $role = Role::create(['name' => 'editor', 'fa_name' => 'ویرایشگر']);

        $this->actingAs($regularUser)->get(route('dashboard.roles.index'))->assertForbidden();
        $this->actingAs($regularUser)->get(route('dashboard.roles.create'))->assertForbidden();
        $this->actingAs($regularUser)->post(route('dashboard.roles.store'), ['name' => 'new-role'])->assertForbidden();
        $this->actingAs($regularUser)->get(route('dashboard.roles.edit', $role))->assertForbidden();
        $this->actingAs($regularUser)->put(route('dashboard.roles.update', $role), ['name' => 'editor'])->assertForbidden();
        $this->actingAs($regularUser)->delete(route('dashboard.roles.destroy', $role))->assertForbidden();

        $this->actingAs($regularUser)->get(route('dashboard.permissions.index'))->assertForbidden();
        $this->actingAs($regularUser)->get(route('dashboard.permissions.create'))->assertForbidden();
        $this->actingAs($regularUser)->post(route('dashboard.permissions.store'), ['name' => 'new-perm'])->assertForbidden();
        $this->actingAs($regularUser)->get(route('dashboard.permissions.edit', $perm))->assertForbidden();
        $this->actingAs($regularUser)->put(route('dashboard.permissions.update', $perm), ['name' => 'permission'])->assertForbidden();
        $this->actingAs($regularUser)->delete(route('dashboard.permissions.destroy', $perm))->assertForbidden();
    }

    public function test_super_admin_can_crud_roles_except_deleting_super_admin(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $permA = Permission::create(['name' => 'posts.create', 'fa_name' => 'ایجاد پست']);
        $permB = Permission::create(['name' => 'posts.edit', 'fa_name' => 'ویرایش پست']);

        $this->actingAs($superAdmin)->get(route('dashboard.roles.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('dashboard.roles.create'))->assertOk();

        $this->actingAs($superAdmin)->post(route('dashboard.roles.store'), [
            'name' => 'author',
            'fa_name' => 'نویسنده',
            'permissions' => [$permA->id],
        ])->assertRedirect(route('dashboard.roles.index'));

        $authorRole = Role::where('name', 'author')->firstOrFail();
        $this->assertSame('نویسنده', $authorRole->fa_name);
        $this->assertTrue($authorRole->hasPermissionTo('posts.create'));

        $this->actingAs($superAdmin)->get(route('dashboard.roles.edit', $authorRole))->assertOk();
        $this->actingAs($superAdmin)->put(route('dashboard.roles.update', $authorRole), [
            'name' => 'senior-author',
            'fa_name' => 'نویسنده ارشد',
            'permissions' => [$permB->id],
        ])->assertRedirect(route('dashboard.roles.index'));

        $authorRole->refresh();
        $this->assertSame('senior-author', $authorRole->name);
        $this->assertSame('نویسنده ارشد', $authorRole->fa_name);
        $this->assertFalse($authorRole->hasPermissionTo('posts.create'));
        $this->assertTrue($authorRole->hasPermissionTo('posts.edit'));

        $this->actingAs($superAdmin)->delete(route('dashboard.roles.destroy', $authorRole))
            ->assertRedirect(route('dashboard.roles.index'));
        $this->assertDatabaseMissing('roles', ['id' => $authorRole->id]);

        $superAdminRole = Role::where('name', 'super-admin')->firstOrFail();
        $this->actingAs($superAdmin)->delete(route('dashboard.roles.destroy', $superAdminRole))
            ->assertRedirect(route('dashboard.roles.index'));
        $this->assertDatabaseHas('roles', ['id' => $superAdminRole->id]);
    }

    public function test_super_admin_can_crud_permissions(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)->get(route('dashboard.permissions.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('dashboard.permissions.create'))->assertOk();

        $this->actingAs($superAdmin)->post(route('dashboard.permissions.store'), [
            'name' => 'users.manage',
            'fa_name' => 'مدیریت کاربران',
        ])->assertRedirect(route('dashboard.permissions.index'));

        $permission = Permission::where('name', 'users.manage')->firstOrFail();
        $this->assertSame('مدیریت کاربران', $permission->fa_name);

        $this->actingAs($superAdmin)->get(route('dashboard.permissions.edit', $permission))->assertOk();
        $this->actingAs($superAdmin)->put(route('dashboard.permissions.update', $permission), [
            'name' => 'users.full',
            'fa_name' => 'دسترسی کامل کاربران',
        ])->assertRedirect(route('dashboard.permissions.index'));

        $permission->refresh();
        $this->assertSame('users.full', $permission->name);
        $this->assertSame('دسترسی کامل کاربران', $permission->fa_name);

        $this->actingAs($superAdmin)->delete(route('dashboard.permissions.destroy', $permission))
            ->assertRedirect(route('dashboard.permissions.index'));
        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_direct_permissions_can_only_be_assigned_by_super_admin_or_users_with_permission_ability(): void
    {
        $editorRole = Role::create(['name' => 'editor', 'fa_name' => 'ویرایشگر']);
        $permCreateUser = Permission::create(['name' => 'user.create', 'fa_name' => 'ایجاد کاربر']);
        $permAccess = Permission::create(['name' => 'permission', 'fa_name' => 'تخصیص دسترسی']);
        $permPosts = Permission::create(['name' => 'posts.publish', 'fa_name' => 'انتشار پست']);

        // 1. User with user.create but without 'permission' ability cannot see or assign direct permissions
        $regularUser = User::factory()->create();
        $regularUser->givePermissionTo($permCreateUser);
        $this->actingAs($regularUser)
            ->get(route('dashboard.users.create'))
            ->assertOk()
            ->assertDontSee('دسترسی‌های مستقیم');

        $this->actingAs($regularUser)->post(route('dashboard.users.store'), [
            'name' => 'Target One',
            'email' => 'target1@example.com',
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'roles' => [$editorRole->id],
            'permissions' => [$permPosts->id],
        ])->assertRedirect(route('dashboard.users.index'));

        $targetOne = User::where('email', 'target1@example.com')->firstOrFail();
        $this->assertTrue($targetOne->hasRole('editor'));
        $this->assertCount(0, $targetOne->permissions);

        // 2. User with user.create + 'permission' ability CAN see and assign direct permissions
        $permissionManager = User::factory()->create();
        $permissionManager->givePermissionTo([$permCreateUser, $permAccess]);

        $this->actingAs($permissionManager)
            ->get(route('dashboard.users.create'))
            ->assertOk()
            ->assertSee('دسترسی‌های مستقیم');

        $this->actingAs($permissionManager)->post(route('dashboard.users.store'), [
            'name' => 'Target Two',
            'email' => 'target2@example.com',
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'roles' => [$editorRole->id],
            'permissions' => [$permPosts->id],
        ])->assertRedirect(route('dashboard.users.index'));

        $targetTwo = User::where('email', 'target2@example.com')->firstOrFail();
        $this->assertTrue($targetTwo->hasRole('editor'));
        $this->assertTrue($targetTwo->hasDirectPermission('posts.publish'));

        // 3. Super-admin CAN also assign direct permissions on edit
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $this->actingAs($superAdmin)->put(route('dashboard.users.update', $targetOne), [
            'name' => 'Target One Updated',
            'email' => 'target1@example.com',
            'status' => '1',
            'roles' => [$editorRole->id],
            'permissions' => [$permPosts->id],
        ])->assertRedirect(route('dashboard.users.index'));

        $targetOne->refresh();
        $this->assertTrue($targetOne->hasDirectPermission('posts.publish'));
    }
}
