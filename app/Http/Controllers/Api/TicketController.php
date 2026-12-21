<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Tickets
 */
class TicketController extends Controller
{
    /**
     * My tickets.
     *
     * Every ticket from the signed-in user's paid orders, with its code and event, soonest event first.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $tickets = Ticket::query()
            ->whereHas('orderItem.order', fn ($q) => $q->where('user_id', $request->user()->id)->where('status', OrderStatus::Paid))
            ->with('orderItem.ticketType.event.venue')
            ->get()
            ->sortBy(fn (Ticket $t) => $t->orderItem->ticketType->event->starts_at)
            ->values();

        return TicketResource::collection($tickets);
    }
}
