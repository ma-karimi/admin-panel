<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ApiDocumentationPermissionSeeder extends Seeder
{
    /**
     * Seed permissions for API documentation and Postman collection export.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            ['name' => 'api-docs.view', 'fa_name' => 'نمایش مستندات'],
            ['name' => 'api-docs.download-postman', 'fa_name' => 'دانلود فایل پستمن کالکشن'],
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
