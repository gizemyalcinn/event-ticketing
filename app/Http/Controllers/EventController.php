<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventIndexRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use App\Services\EventCatalog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EventController extends Controller
{
    /** Times are stored in UTC and shown to visitors in Turkish time. */
    public const DISPLAY_TZ = 'Europe/Istanbul';

    public function __construct(private EventCatalog $catalog) {}

    public function index(EventIndexRequest $request): View
    {
        Gate::authorize('viewAny', Event::class);

        $filters = $request->validated();

        $events = $this->catalog->query($filters)
            ->with(['venue', 'categories'])
            ->withMin('ticketTypes', 'price')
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
