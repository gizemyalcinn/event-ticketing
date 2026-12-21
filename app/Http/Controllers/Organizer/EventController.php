<?php

namespace App\Http\Controllers\Organizer;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Organizer\EventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use App\Services\EventLifecycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** The organizer's own events: list, create, edit, publish, cancel, delete. */
class EventController extends Controller
{
    public function __construct(private EventLifecycle $lifecycle) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $events = Event::query()
            // Admins see every event here; organizers only their own.
            ->unless($user->hasRole(RoleName::Admin), fn ($q) => $q->where('user_id', $user->id))
            ->with(['venue', 'ticketTypes' => fn ($q) => $q->withSold()])
            ->with('user')
            ->orderBy('starts_at')
            ->get();

        // Still to come (or running now) first, soonest on top; finished ones below, latest first.
        [$upcoming, $past] = $events->partition(fn (Event $e) => ($e->ends_at ?? $e->starts_at)->isFuture());

        return view('organizer.events.index', [
            'upcoming' => $upcoming,
            'past' => $past->reverse(),
            'showOwner' => $user->hasRole(RoleName::Admin),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Event::class);

        return view('organizer.events.form', $this->formData(new Event));
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $event = $request->user()->events()->create($request->eventAttributes());
        $event->categories()->sync($request->validated('categories', []));

        return redirect()->route('organizer.events.edit', $event)
            ->with('status', __('Draft saved. Add ticket types, then publish.'));
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        $event->load(['ticketTypes' => fn ($q) => $q->withSold()->orderBy('price')]);

        return view('organizer.events.form', $this->formData($event));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->update($request->eventAttributes());
        $event->categories()->sync($request->validated('categories', []));

        return back()->with('status', __('Changes saved.'));
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('delete', $event);

        $this->lifecycle->delete($event);

        return redirect()->route('organizer.events.index')->with('status', __('Draft deleted.'));
    }

    public function publish(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);
        $this->lifecycle->publish($event);

        return back()->with('status', __('Published. The event is now on sale.'));
    }

    public function unpublish(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);
        $this->lifecycle->unpublish($event);

        return back()->with('status', __('Back to draft. The event is hidden again.'));
    }

    public function cancel(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);
        $this->lifecycle->cancel($event);

        return back()->with('status', __('Event cancelled. Sales are closed.'));
    }

    private function formData(Event $event): array
    {
        return [
            'event' => $event,
            'venues' => Venue::orderBy('city')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }
}
