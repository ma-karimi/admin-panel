<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class EmployeePermissionSeeder extends Seeder
{
    /**
     * Seed permissions for employee contact cards management.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            ['name' => 'employees.view', 'fa_name' => 'مشاهده کارت تماس کارمندان'],
            ['name' => 'employees.create', 'fa_name' => 'ایجاد کارت تماس کارمند'],
            ['name' => 'employees.edit', 'fa_name' => 'ویرایش کارت تماس کارمند'],
            ['name' => 'employees.delete', 'fa_name' => 'حذف کارت تماس کارمند'],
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
