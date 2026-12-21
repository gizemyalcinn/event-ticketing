<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventIndexRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\EventCatalog;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/**
 * @tags Events
 */
class EventController extends Controller
{
    public function __construct(private EventCatalog $catalog) {}

    /**
     * List upcoming events.
     *
     * Published events that have not ended, soonest first, 20 per page. Same filters as the site.
     *
     * @unauthenticated
     */
    public function index(EventIndexRequest $request): AnonymousResourceCollection
    {
        $events = $this->catalog->query($request->validated())
            ->with(['venue', 'categories'])
            ->withMin('ticketTypes', 'price')
            ->paginate(20)
            ->withQueryString();

        return EventResource::collection($events);
    }

    /**
     * Show an event.
     *
     * With its ticket types, prices and how many tickets are left. Drafts and cancelled events
     * answer 404 unless the token belongs to their organizer or an admin.
     *
     * @unauthenticated
     */
    public function show(Event $event): EventResource
    {
        abort_unless(Gate::forUser(auth('sanctum')->user())->allows('view', $event), 404);

        return new EventResource($event->load([
            'venue',
            'categories',
            'ticketTypes' => fn ($q) => $q->withSold()->orderBy('price'),
        ]));
    }
}
