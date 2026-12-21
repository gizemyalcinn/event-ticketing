<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Http\Controllers\EventController;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * The public event list: published events that have not ended, with the visitor's filters.
 * Shared by the web page and the API so both answer the same question the same way.
 */
class EventCatalog
{
    /** @param  array{q?: ?string, category?: ?int, city?: ?string, when?: ?string}  $filters */
    public function query(array $filters): Builder
    {
        return Event::query()
            ->where('status', EventStatus::Published)
            ->where(fn (Builder $q) => $q
                ->where('ends_at', '>=', now())
                ->orWhere(fn (Builder $q) => $q->whereNull('ends_at')->where('starts_at', '>=', now())))
            ->when($filters['q'] ?? null, fn (Builder $q, string $text) => $q->whereLike('title', '%'.$text.'%'))
            ->when($filters['category'] ?? null, fn (Builder $q, int $id) => $q->whereHas('categories', fn (Builder $c) => $c->whereKey($id)))
            ->when($filters['city'] ?? null, fn (Builder $q, string $city) => $q->whereHas('venue', fn (Builder $v) => $v->where('city', $city)))
            ->when($filters['when'] ?? null, function (Builder $q, string $when) {
                [$from, $to] = $this->range($when);

                // Overlap: the event starts before the window ends and has not ended before it starts.
                $q->where('starts_at', '<=', $to)
                    ->where(fn (Builder $q) => $q->where('ends_at', '>=', $from)
                        ->orWhere(fn (Builder $q) => $q->whereNull('ends_at')->where('starts_at', '>=', $from)));
            })
            ->orderBy('starts_at');
    }

    /**
     * The UTC window for a date preset, computed from the visitor's (Turkish) calendar.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function range(string $when): array
    {
        $now = now(EventController::DISPLAY_TZ);

        [$from, $to] = match ($when) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            // On Saturday or Sunday: from today to Sunday night. Otherwise: the coming Saturday and Sunday.
            'weekend' => $now->isWeekend()
                ? [$now->copy()->startOfDay(), $now->copy()->endOfWeek(Carbon::SUNDAY)]
                : [$now->copy()->next(Carbon::SATURDAY)->startOfDay(), $now->copy()->next(Carbon::SUNDAY)->endOfDay()],
            'week' => [$now->copy()->startOfDay(), $now->copy()->endOfWeek(Carbon::SUNDAY)],
            'month' => [$now->copy()->startOfDay(), $now->copy()->endOfMonth()],
        };

        return [$from->utc(), $to->utc()];
    }
}
