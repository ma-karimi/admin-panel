<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::firstOrCreate(
            [
                'name' => 'super-admin',
                'guard_name' => config('auth.defaults.guard', 'web'),
            ],
            [
                'fa_name' => 'سوپر ادمین',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::where('name', 'super-admin')
            ->where('guard_name', config('auth.defaults.guard', 'web'))
            ->delete();
    }
};
