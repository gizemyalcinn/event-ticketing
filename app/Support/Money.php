<?php

namespace App\Support;

use Illuminate\Support\Number;

class Money
{
    /**
     * Format an amount stored in kuruş as Turkish lira for the current locale.
     * Whole lira amounts drop the decimals: 45000 -> "₺450", 45050 -> "₺450,50".
     */
    public static function format(int $kurus): string
    {
        return Number::currency(
            $kurus / 100,
            in: 'TRY',
            locale: app()->getLocale(),
            precision: $kurus % 100 === 0 ? 0 : 2,
        );
    }

    /**
     * The amount as an organizer types it into a form: Turkish digits, no currency sign.
     * 45000 -> "450", 125050 -> "1.250,50" (TicketTypeRequest reads both back).
     */
    public static function input(int $kurus): string
    {
        return number_format($kurus / 100, $kurus % 100 === 0 ? 0 : 2, ',', '.');
    }
}
