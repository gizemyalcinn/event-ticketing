<?php

namespace App\Http\Resources;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Event */
class EventResource extends JsonResource
{
    use Concerns;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->when($request->routeIs('api.events.show'), $this->description),
            'status' => $this->status->value,
            'starts_at' => self::time($this->starts_at),
            'ends_at' => self::time($this->ends_at),
            'on_sale' => $this->isOnSale(),
            /** Lowest ticket price in kuruş; null when the event has no ticket types. */
            'price_from' => $this->when(array_key_exists('ticket_types_min_price', $this->getAttributes()), fn () => $this->ticket_types_min_price === null ? null : (int) $this->ticket_types_min_price),
            'venue' => new VenueResource($this->whenLoaded('venue')),
            'categories' => $this->whenLoaded('categories', fn () => $this->categories->pluck('name')),
            'ticket_types' => TicketTypeResource::collection($this->whenLoaded('ticketTypes')),
            'url' => route('events.show', $this->resource),
        ];
    }
}
