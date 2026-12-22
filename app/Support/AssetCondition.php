<?php

namespace App\Support;

final class AssetCondition
{
    public const GOOD = 'good';

    public const DAMAGED = 'damaged';

    public const LOST = 'lost';

    /**
     * Label kondisi alat saat dikembalikan.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::GOOD => 'Baik',
            self::DAMAGED => 'Rusak',
            self::LOST => 'Hilang',
        ];
    }

    public static function label(?string $condition): string
    {
        return self::options()[$condition] ?? ucfirst((string) $condition);
    }

    public static function color(?string $condition): string
    {
        return match ($condition) {
            self::GOOD => 'success',
            self::DAMAGED => 'warning',
            self::LOST => 'danger',
            default => 'gray',
        };
    }
}
