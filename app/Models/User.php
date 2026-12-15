<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\HasApiTokens;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'cellphone', 'title', 'avatar', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements Auditable
{
    /** @use HasFactory<UserFactory> */
    use AuditableTrait, HasApiTokens, HasFactory, HasRoles, Notifiable;

    /**
     * Attributes to exclude from the Audit.
     *
     * @var array<int, string>
     */
    protected array $auditExclude = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://') || str_starts_with($this->avatar, '/')) {
                return $this->avatar;
            }

            return asset('storage/'.$this->avatar);
        }

        return asset('assets/img/avatars/1.png');
    }

    public static function resolveAvatar(?UploadedFile $file, ?string $existingAvatar = null, bool $remove = false): ?string
    {
        if ($file !== null) {
            self::deleteStoredAvatar($existingAvatar);

            return $file->store('avatars', 'public');
        }

        if ($remove) {
            self::deleteStoredAvatar($existingAvatar);

            return null;
        }

        return $existingAvatar;
    }

    public static function deleteStoredAvatar(?string $avatar): void
    {
        if ($avatar && str_starts_with($avatar, 'avatars/')) {
            Storage::disk('public')->delete($avatar);
        }
    }
}
