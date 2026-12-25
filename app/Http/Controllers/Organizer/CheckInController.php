<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EventController;
use App\Models\Event;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** The door: scan or type a ticket code, see at once whether to let the person in. */
class CheckInController extends Controller
{
    public function __construct(private CheckInService $checkIn) {}

    public function show(Event $event): View
    {
        Gate::authorize('checkIn', $event);

        return view('organizer.check-in', [
            'event' => $event->load('venue'),
            'counts' => $this->checkIn->counts($event),
        ]);
    }

    /** JSON for the scanner page; a redirect with the result when the page runs without JavaScript. */
    public function store(Request $request, Event $event): JsonResponse|RedirectResponse
    {
        Gate::authorize('checkIn', $event);

        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);

        ['result' => $result, 'ticket' => $ticket] = $this->checkIn->checkIn($event, $data['code']);

        $payload = [
            'result' => $result,
            'message' => str_replace(':time', $ticket?->checked_in_at?->timezone(EventController::DISPLAY_TZ)->format('H:i') ?? '', $this->message($result)),
            'code' => $ticket?->code ?? CheckInService::normalize($data['code']),
            'type' => $ticket?->orderItem->ticketType->name,
            'holder' => $ticket?->orderItem->order->user->shownName(),
            'checked_in_at' => $ticket?->checked_in_at?->timezone(EventController::DISPLAY_TZ)->format('H:i'),
            'counts' => $this->checkIn->counts($event),
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return back()->with('check_in', $payload);
    }

    private function message(string $result): string
    {
        return match ($result) {
            CheckInService::ADMITTED => __('Valid ticket. Let them in.'),
            CheckInService::ALREADY_USED => __('Already used. This ticket was checked in at :time.'),
            CheckInService::WRONG_EVENT => __('This ticket is for another event.'),
            CheckInService::EVENT_CANCELLED => __('This event was cancelled; tickets cannot be checked in.'),
            default => __('No ticket with this code.'),
        };
    }
}
