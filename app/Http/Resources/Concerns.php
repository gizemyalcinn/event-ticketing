<?php

namespace App\Http\Resources;

use App\Http\Controllers\EventController;
use Illuminate\Support\Carbon;

/** Shared formats: times as ISO 8601 in Turkish time, money as whole kuruş. */
trait Concerns
{
    protected static function time(?Carbon $time): ?string
    {
        return $time?->copy()->timezone(EventController::DISPLAY_TZ)->toIso8601String();
    }
}
