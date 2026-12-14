<?php

namespace App\Support;

class SlugHelper
{
    /**
     * Convert a string into a Persian-friendly URL slug.
     */
    public static function slugify(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = preg_replace('/[^\p{L}\p{N}\s_-]+/u', '', $value) ?? '';
        $value = preg_replace('/[\s_]+/u', '-', $value) ?? '';
        $value = preg_replace('/-+/u', '-', $value) ?? '';

        return trim($value, '-');
    }
}
