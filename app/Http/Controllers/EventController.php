<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Http\Requests\EventIndexRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventController extends Controller
{
    /** Times are stored in UTC and shown to visitors in Turkish time. */
    public const DISPLAY_TZ = 'Europe/Istanbul';

    public function index(EventIndexRequest $request): View
    {
        Gate::authorize('viewAny', Event::class);

        $filters = $request->validated();

        $events = Event::query()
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
            ->with(['venue', 'categories'])
            ->withMin('ticketTypes', 'price')
            ->orderBy('starts_at')
            ->paginate(20)
            ->withQueryString();

        // One "day ticket" per calendar day, in Turkish time.
        $days = $events->getCollection()
            ->groupBy(fn (Event $event) => $event->starts_at->timezone(self::DISPLAY_TZ)->toDateString());

        return view('events.index', [
            'events' => $events,
            'days' => $days,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
            'cities' => Venue::query()->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    /**
     * The UTC window for a date preset, computed from the visitor's (Turkish) calendar.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function range(string $when): array
    {
        $now = now(self::DISPLAY_TZ);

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

    public function show(Event $event): View
    {
        // Drafts and cancelled events exist only for their owner and admins; for everyone else
        // they are "not found" (404), so the URL does not reveal that a hidden event exists.
        abort_unless(Gate::allows('view', $event), 404);

        $event->load([
            'venue',
            'categories',
            'ticketTypes' => fn ($q) => $q->withSold()->orderBy('price'),
        ]);

        // A guest who signs in from this page should land back here, not on the home page.
        if (auth()->guest()) {
            redirect()->setIntendedUrl(route('events.show', $event));
        }

        return view('events.show', ['event' => $event]);
    }
}
