<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Menu extends Model implements Auditable
{
    use AuditableTrait, HasFactory, NodeTrait;

    protected $fillable = [
        'parent_id',
        'title',
        'url',
        'order',
        'level',
        'strong',
    ];

    /**
     * Format node recursively for admin panel tree UI.
     *
     * @return array<string, mixed>
     */
    public function toApiArray(): array
    {
        $children = $this->children
            ->sortBy([
                fn (Menu $item) => $item->order ?? 0,
                fn (Menu $item) => $item->_lft ?? 0,
            ])
            ->values()
            ->map(fn (Menu $child) => $child->toApiArray())
            ->all();

        return [
            'id' => $this->id,
            'name' => $this->title ?? '',
            'to' => static::normalizeUrl((string) ($this->url ?? '#')),
            'parent_id' => $this->parent_id,
            'order' => $this->order,
            'level' => $this->level,
            'strong' => $this->strong,
            'children' => $children,
        ];
    }

    /**
     * Format node recursively for public API V2 menu consumers.
     *
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        $children = $this->children
            ->sortBy([
                fn (Menu $item) => $item->order ?? 0,
                fn (Menu $item) => $item->_lft ?? 0,
            ])
            ->values()
            ->map(fn (Menu $child) => $child->toPublicArray())
            ->all();

        $level = $this->level;
        if ($level === null || $level === '') {
            $level = 1;
        }

        return [
            'id' => $this->id,
            'to' => static::normalizeUrl((string) ($this->url ?? '#')),
            'name' => $this->title ?? '',
            'level' => $level,
            'slug' => 'menu-'.$this->id,
            'strong' => $this->strong,
            'children' => $children,
        ];
    }

    /**
     * Strip same-site hostnames so internal links stay relative.
     */
    public static function normalizeUrl(string $url): string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return '#';
        }

        if (! preg_match('#^https?://#i', $trimmed)) {
            return str_starts_with($trimmed, '/') || $trimmed === '#'
                ? $trimmed
                : '/'.$trimmed;
        }

        $parsed = parse_url($trimmed);
        $host = strtolower($parsed['host'] ?? '');
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        $isInternal = $host === 'localhost'
            || $host === '127.0.0.1'
            || ($appHost !== '' && $host === $appHost)
            || str_ends_with($host, '.test');

        if (! $isInternal) {
            return $trimmed;
        }

        $path = $parsed['path'] ?? '/';
        $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';
        $fragment = isset($parsed['fragment']) ? '#'.$parsed['fragment'] : '';

        return ($path === '' ? '/' : $path).$query.$fragment;
    }
}
