<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Employee extends Model implements Auditable
{
    use AuditableTrait, HasFactory, SoftDeletes;

    public const DISPLAY_MODE_PAGE = 'page';

    public const DISPLAY_MODE_VCF = 'vcf';

    /**
     * @var array<string, string>
     */
    public const DISPLAY_MODES = [
        self::DISPLAY_MODE_PAGE => 'نمایش صفحه کارت تماس',
        self::DISPLAY_MODE_VCF => 'ارائه مستقیم فایل VCF',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'job_title',
        'company_name',
        'company_logo',
        'avatar',
        'mobile',
        'phone',
        'email',
        'website',
        'company_address',
        'social_links',
        'notes',
        'display_mode',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $employee): void {
            if (empty($employee->token)) {
                $employee->token = (string) Str::uuid();
            }

            if (empty($employee->display_mode)) {
                $employee->display_mode = self::DISPLAY_MODE_PAGE;
            }
        });

        static::updating(function (self $employee): void {
            if ($employee->isDirty('token')) {
                $employee->token = (string) $employee->getOriginal('token');
            }
        });
    }

    public function getContactCardUrlAttribute(): string
    {
        return route('contact-cards.show', $this->token);
    }

    public function getVcardUrlAttribute(): string
    {
        return route('contact-cards.vcard', $this->token);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->resolvePublicUrl($this->avatar);
    }

    public function getCompanyLogoUrlAttribute(): ?string
    {
        return $this->resolvePublicUrl($this->company_logo);
    }

    /**
     * @return array<int, array{platform: string, label: string, url: string}>
     */
    public function getNormalizedSocialLinksAttribute(): array
    {
        $links = $this->social_links;
        if (! is_array($links)) {
            return [];
        }

        $normalized = [];
        foreach ($links as $item) {
            if (! is_array($item)) {
                continue;
            }

            $url = trim((string) ($item['url'] ?? ''));
            if ($url === '') {
                continue;
            }

            $platform = trim((string) ($item['platform'] ?? 'link'));
            $label = trim((string) ($item['label'] ?? ''));

            $normalized[] = [
                'platform' => $platform !== '' ? $platform : 'link',
                'label' => $label !== '' ? $label : ($platform !== '' ? ucfirst($platform) : 'لینک'),
                'url' => $url,
            ];
        }

        return $normalized;
    }

    public static function resolveImage(?UploadedFile $file, string $directory, ?string $existingPath = null, bool $remove = false): ?string
    {
        $dir = trim($directory, '/');

        if ($file !== null) {
            self::deleteStoredImage($existingPath, $dir);

            return $file->store($dir, 'public');
        }

        if ($remove) {
            self::deleteStoredImage($existingPath, $dir);

            return null;
        }

        return $existingPath;
    }

    public static function deleteStoredImage(?string $path, string $directory): void
    {
        $prefix = trim($directory, '/').'/';
        if ($path && str_starts_with($path, $prefix)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function resolvePublicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/'.$path);
    }
}
