<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Ticket */
class TicketResource extends JsonResource
{
    use Concerns;

    public function toArray(Request $request): array
    {
        return [
            'code' => $this->code,
            'type' => $this->orderItem->ticketType->name,
            'checked_in_at' => self::time($this->checked_in_at),
            'event' => $this->when($this->relationLoaded('orderItem') && $this->orderItem->ticketType->relationLoaded('event'),
                fn () => new EventResource($this->orderItem->ticketType->event)),
        ];
    }
}
