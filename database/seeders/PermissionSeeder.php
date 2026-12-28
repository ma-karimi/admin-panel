<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Seed permissions for blog posts, blog categories, and menu management.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            ['name' => 'blog-posts.create', 'fa_name' => 'ایجاد پست'],
            ['name' => 'blog-posts.edit', 'fa_name' => 'ویرایش پست'],
            ['name' => 'blog-posts.delete', 'fa_name' => 'حذف پست'],

            ['name' => 'blog-categories.create', 'fa_name' => 'ایجاد دسته‌بندی پست'],
            ['name' => 'blog-categories.edit', 'fa_name' => 'ویرایش دسته‌بندی پست'],
            ['name' => 'blog-categories.delete', 'fa_name' => 'حذف دسته‌بندی پست'],

            ['name' => 'menu.create', 'fa_name' => 'ایجاد منو'],
            ['name' => 'menu.edit', 'fa_name' => 'ویرایش منو'],
            ['name' => 'menu.delete', 'fa_name' => 'حذف منو'],

            ['name' => 'user.create', 'fa_name' => 'ایجاد کاربر'],
            ['name' => 'users.edit', 'fa_name' => 'ویرایش کاربر'],
            ['name' => 'users.delete', 'fa_name' => 'حذف کاربر'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => 'web',
                ],
                [
                    'fa_name' => $permission['fa_name'],
                ]
            );
        }
    }
}
