<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

/**
 * Admits one ticket at the door. A ticket can be used once: the row is locked while it is
 * checked, so two gates scanning the same code at the same moment cannot both let it in.
 */
class CheckInService
{
    public const ADMITTED = 'admitted';

    public const ALREADY_USED = 'already_used';

    public const WRONG_EVENT = 'wrong_event';

    public const NOT_FOUND = 'not_found';

    public const EVENT_CANCELLED = 'event_cancelled';

    /**
     * @return array{result: string, ticket: ?Ticket}
     */
    public function checkIn(Event $event, string $input): array
    {
        if ($event->status === EventStatus::Cancelled) {
            return ['result' => self::EVENT_CANCELLED, 'ticket' => null];
        }

        $code = self::normalize($input);

        return DB::transaction(function () use ($event, $code) {
            $ticket = Ticket::where('code', $code)->lockForUpdate()->first();

            if (! $ticket) {
                return ['result' => self::NOT_FOUND, 'ticket' => null];
            }

            $ticket->load('orderItem.ticketType', 'orderItem.order.user');

            if ($ticket->orderItem->ticketType->event_id !== $event->id) {
                return ['result' => self::WRONG_EVENT, 'ticket' => null];
            }

            if ($ticket->checked_in_at) {
                return ['result' => self::ALREADY_USED, 'ticket' => $ticket];
            }

            $ticket->update(['checked_in_at' => now()]);

            return ['result' => self::ADMITTED, 'ticket' => $ticket];
        });
    }

    /** Tickets of this event and how many of them are in. */
    public function counts(Event $event): array
    {
        $tickets = Ticket::whereHas('orderItem.ticketType', fn ($q) => $q->where('event_id', $event->id));

        return [
            'in' => (clone $tickets)->whereNotNull('checked_in_at')->count(),
            'total' => $tickets->count(),
        ];
    }

    /**
     * Whatever was typed or scanned -> CRW-XXXX-XXXX. Accepts lower case, spaces and missing
     * dashes ("crw 7qx4m2pa").
     */
    public static function normalize(string $input): string
    {
        $chars = preg_replace('/[^A-Z0-9]/', '', mb_strtoupper(trim($input)));

        if (str_starts_with($chars, 'CRW')) {
            $chars = substr($chars, 3);
        }

        return strlen($chars) === 8 ? 'CRW-'.substr($chars, 0, 4).'-'.substr($chars, 4) : $chars;
    }
}
