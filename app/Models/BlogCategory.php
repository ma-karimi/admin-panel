<?php

namespace App\Models;

use App\Support\SlugHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class BlogCategory extends Model implements Auditable
{
    use AuditableTrait, NodeTrait, SoftDeletes;

    protected $fillable = [
        'title',
        'rss_title',
        'slug',
        'noindex',
        'view_name',
        'post_view_name',
        'page_view_name',
        'business_page_view_name',
        'content',
        'excerpt',
        'featured_image',
        'featured_image_path',
        'featured_video',
        'featured_video_path',
        'has_rss',
        'featured',
        'views_count',
        'unique_views_count',
        'state',
        'parent_id',
        'ordering',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
            'state' => 'integer',
            'ordering' => 'integer',
        ];
    }

    public function getLftName(): string
    {
        return 'lft';
    }

    public function getRgtName(): string
    {
        return 'rgt';
    }

    public function getParentIdName(): string
    {
        return 'parent_id';
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value !== null ? rawurldecode($value) : null,
            set: fn (?string $value) => SlugHelper::slugify($value),
        );
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('state', 1);
    }

    public function scopeDisabled(Builder $query): Builder
    {
        return $query->where('state', 0);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(
            BlogPost::class,
            'blog_post_categories',
            'blog_category_id',
            'blog_post_id'
        );
    }

    public function directPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'blog_category_id');
    }

    /**
     * Format node recursively for public API consumers.
     *
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        $children = $this->children
            ->where('state', 1)
            ->sortBy([
                fn (BlogCategory $item) => $item->ordering ?? 0,
                fn (BlogCategory $item) => $item->lft ?? 0,
            ])
            ->values()
            ->map(fn (BlogCategory $child) => $child->toPublicArray())
            ->all();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'parent_id' => $this->parent_id,
            'children' => $children,
        ];
    }

    /**
     * Return id => title map for select inputs.
     *
     * @return array<int, string>
     */
    public static function allWithTitle(): array
    {
        return static::query()
            ->orderBy('title')
            ->pluck('title', 'id')
            ->all();
    }
}
