<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    /** "My tickets": every ticket from the user's paid orders, upcoming events first. */
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->whereHas('orderItem.order', fn ($q) => $q
                ->where('user_id', $request->user()->id)
                ->where('status', OrderStatus::Paid))
            ->with('orderItem.ticketType.event.venue')
            ->get()
            ->sortBy(fn (Ticket $t) => $t->orderItem->ticketType->event->starts_at);

        // Upcoming events first, past ones after; each event's tickets together.
        [$upcoming, $past] = $tickets
            ->groupBy(fn (Ticket $t) => $t->orderItem->ticketType->event_id)
            ->partition(fn ($group) => $group->first()->orderItem->ticketType->event->isOnSale());

        return view('tickets.index', ['upcoming' => $upcoming, 'past' => $past->reverse()]);
    }
}
