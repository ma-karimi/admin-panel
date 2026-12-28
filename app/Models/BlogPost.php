<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Support\SlugHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Morilog\Jalali\Jalalian;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class BlogPost extends Model implements Auditable
{
    use AuditableTrait, SoftDeletes;

    protected $fillable = [
        'title',
        'meta_title',
        'slug',
        'view_name',
        'content',
        'excerpt',
        'featured_image',
        'image_alt',
        'status',
        'featured',
        'likes_count',
        'dislikes_count',
        'views_count',
        'comments_count',
        'unique_likes_count',
        'unique_dislikes_count',
        'unique_views_count',
        'ordering',
        'sources',
        'comment_status',
        'blog_category_id',
        'published_at',
        'expired_at',
        'source',
        'source_name',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $appends = [
        'image_url',
        'thumb_url',
        'persian_status',
        'is_scheduled',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'featured' => 'boolean',
            'published_at' => 'datetime',
            'expired_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value !== null ? rawurldecode($value) : null,
            set: fn (?string $value) => SlugHelper::slugify($value),
        );
    }

    public function blog_category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function blog_categories(): BelongsToMany
    {
        return $this->belongsToMany(
            BlogCategory::class,
            'blog_post_categories',
            'blog_post_id',
            'blog_category_id'
        );
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Published->value);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where(function (Builder $q) use ($now) {
                $q->where('published_at', '<=', $now)->orWhereNull('published_at');
            })
            ->where(function (Builder $q) use ($now) {
                $q->where('expired_at', '>=', $now)->orWhereNull('expired_at');
            });
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->featured_image && Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/'.$this->featured_image);
        }

        return asset('assets/img/avatars/1.png');
    }

    public function getThumbUrlAttribute(): string
    {
        return $this->image_url;
    }

    public function getPersianStatusAttribute(): string
    {
        return PostStatus::tryFrom((int) $this->status)?->label() ?? 'نامشخص';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return PostStatus::tryFrom((int) $this->status)?->badgeClass() ?? 'bg-label-secondary';
    }

    public function getIsScheduledAttribute(): bool
    {
        return (int) $this->status === PostStatus::Published->value
            && $this->published_at !== null
            && $this->published_at->isFuture();
    }

    public function getUrlAttribute(): string
    {
        $categorySlug = $this->blog_category?->slug ?? 'general';

        return "/mag/{$categorySlug}/{$this->slug}";
    }

    public function jalaliCreatedAt(): string
    {
        return $this->created_at
            ? Jalalian::fromCarbon($this->created_at->timezone('Asia/Tehran'))->format('Y/m/d')
            : '—';
    }

    public function jalaliPublishedAt(): string
    {
        return $this->published_at
            ? Jalalian::fromCarbon($this->published_at->timezone('Asia/Tehran'))->format('Y/m/d H:i')
            : '—';
    }
}
