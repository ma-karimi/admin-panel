<?php

use App\Models\User;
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

        $role = Role::firstOrCreate(
            [
                'name' => 'super-admin',
                'guard_name' => config('auth.defaults.guard', 'web'),
            ],
            [
                'fa_name' => 'سوپر ادمین',
            ]
        );

        $user = User::query()
            ->where('email', 'karimi.mak@gmail.com')
            ->first();

        if (! $user) {
            $user = new User;
            if (! User::query()->whereKey(1)->exists()) {
                $user->id = 1;
            }
            $user->name = 'محمد امین کریمی';
            $user->email = 'karimi.mak@gmail.com';
            $user->cellphone = '09122717839';
            $user->title = 'توسعه دهنده';
            $user->avatar = null;
            $user->status = true;
            $user->email_verified_at = null;
            $user->password = '2717839Ja';
            $user->remember_token = null;
            $user->save();
        }

        if (! $user->hasRole($role->name)) {
            $user->assignRole($role);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $user = User::query()->where('email', 'karimi.mak@gmail.com')->first();

        if ($user) {
            $user->removeRole('super-admin');
            $user->delete();
        }
    }
};
