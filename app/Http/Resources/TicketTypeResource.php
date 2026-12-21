<?php

namespace App\Http\Resources;

use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin TicketType */
class TicketTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            /** Price in kuruş (1/100 lira). */
            'price' => $this->price,
            'currency' => 'TRY',
            /** Tickets still available: paid ones and live 15-minute holds are taken. */
            'remaining' => $this->when(array_key_exists('sold', $this->resource->getAttributes()), fn () => $this->remaining()),
        ];
    }
}
