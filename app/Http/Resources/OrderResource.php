<?php

namespace App\Http\Resources;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Order */
class OrderResource extends JsonResource
{
    use Concerns;

    public function toArray(Request $request): array
    {
        // An unpaid order past its hold is shown as what it is, even before the cleanup job runs.
        $status = $this->status === OrderStatus::Pending && $this->isExpired() ? 'expired' : $this->status->value;

        return [
            'id' => $this->id,
            'status' => $status,
            /** Total in kuruş. */
            'total' => $this->total_amount,
            'currency' => 'TRY',
            'created_at' => self::time($this->created_at),
            /** Until when the tickets are held; null once the order is no longer pending. */
            'hold_expires_at' => $this->when($status === 'pending', fn () => self::time($this->holdExpiresAt())),
            'paid_at' => self::time($this->paid_at),
            'items' => $this->orderItems->map(fn ($item) => [
                'ticket_type_id' => $item->ticket_type_id,
                'name' => $item->ticketType->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
            ]),
            'tickets' => TicketResource::collection($this->whenLoaded('tickets')),
        ];
    }
}
