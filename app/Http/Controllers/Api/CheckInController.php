<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\Event;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * @tags Check-in
 */
class CheckInController extends Controller
{
    public function __construct(private CheckInService $checkIn) {}

    /**
     * Check a ticket in.
     *
     * For a door scanner app. The event's organizer (or an admin) sends the scanned or typed
     * code; a ticket is admitted once. `result` is one of `admitted`, `already_used`,
     * `wrong_event`, `not_found`, `event_cancelled`; only `admitted` means let them in.
     * The answer is always 200 for a checked code: a refusal is a normal door outcome, not an error.
     */
    public function store(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('checkIn', $event);

        $data = $request->validate([
            /** The ticket code, e.g. CRW-7QX4-M2PA. Case, spaces and dashes are forgiven. */
            'code' => ['required', 'string', 'max:40'],
        ]);

        ['result' => $result, 'ticket' => $ticket] = $this->checkIn->checkIn($event, $data['code']);

        return response()->json([
            'result' => $result,
            'admitted' => $result === CheckInService::ADMITTED,
            'ticket' => $ticket ? new TicketResource($ticket) : null,
            'holder' => $ticket?->orderItem->order->user->shownName(),
            'counts' => $this->checkIn->counts($event),
        ]);
    }
}
