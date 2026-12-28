<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ImpersonatePermissionSeeder extends Seeder
{
    /**
     * Seed permission for user impersonation.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::updateOrCreate(
            [
                'name' => 'impersonate',
                'guard_name' => 'web',
            ],
            [
                'fa_name' => 'ورود از طرف کاربر (Impersonate)',
            ]
        );
    }
}
