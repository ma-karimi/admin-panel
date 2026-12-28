<?php

namespace App\Enums;

enum PostStatus: int
{
    case Draft = 0;
    case Published = 1;
    case Archived = 2;

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'پیش‌نویس',
            self::Published => 'منتشر شده',
            self::Archived => 'آرشیو شده',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-label-warning',
            self::Published => 'bg-label-success',
            self::Archived => 'bg-label-secondary',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function map(): array
    {
        $map = [];
        foreach (self::cases() as $case) {
            $map[$case->value] = $case->label();
        }

        return $map;
    }
}
