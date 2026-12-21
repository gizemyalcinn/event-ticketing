<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organizer\TicketTypeRequest;
use App\Models\Event;
use App\Models\TicketType;
use App\Services\EventLifecycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** Ticket types are part of their event: whoever may edit the event may edit its types. */
class TicketTypeController extends Controller
{
    public function __construct(private EventLifecycle $lifecycle) {}

    public function store(TicketTypeRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->ticketTypes()->create($request->typeAttributes());

        return back()->with('status', __('Ticket type added.'));
    }

    public function update(TicketTypeRequest $request, Event $event, TicketType $ticketType): RedirectResponse
    {
        Gate::authorize('update', $event);

        try {
            $this->lifecycle->updateTicketType($ticketType, $request->typeAttributes());
        } catch (ValidationException $e) {
            throw $e->errorBag(TicketTypeRequest::bagFor($ticketType));
        }

        return back()->with('status', __('Ticket type saved.'));
    }

    public function destroy(Event $event, TicketType $ticketType): RedirectResponse
    {
        Gate::authorize('update', $event);

        $this->lifecycle->deleteTicketType($ticketType);

        return back()->with('status', __('Ticket type deleted.'));
    }
}
