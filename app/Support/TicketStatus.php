<?php

namespace App\Support;

final class TicketStatus
{
    public const BOOKED = 'booked';

    public const BORROWED = 'borrowed';

    public const VERIFYING = 'verifying';

    public const RETURNED = 'returned';

    public const CANCELLED = 'cancelled';

    /**
     * Label status peminjaman dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::BOOKED => 'Dipesan',
            self::BORROWED => 'Dipinjam',
            self::VERIFYING => 'Menunggu Verifikasi',
            self::RETURNED => 'Dikembalikan',
            self::CANCELLED => 'Dibatalkan',
        ];
    }

    public static function label(?string $status): string
    {
        return self::options()[$status] ?? ucfirst((string) $status);
    }

    public static function color(?string $status): string
    {
        return match ($status) {
            self::BOOKED => 'info',
            self::BORROWED => 'primary',
            self::VERIFYING => 'warning',
            self::RETURNED => 'success',
            self::CANCELLED => 'danger',
            default => 'gray',
        };
    }

    /**
     * Status peminjaman yang masih berjalan (belum dikembalikan).
     *
     * @return array<int, string>
     */
    public static function activeStatuses(): array
    {
        return [self::BORROWED, self::VERIFYING];
    }
}
