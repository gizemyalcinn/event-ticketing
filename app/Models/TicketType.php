<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketType extends Model
{
    use HasFactory;
    protected $fillable = ['event_id', 'name', 'price', 'quantity'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Adds a `sold` column: tickets of this type in orders that are not cancelled.
     * Usage: TicketType::withSold()->get(), or $event->load(['ticketTypes' => fn ($q) => $q->withSold()]).
     */
    public function scopeWithSold(Builder $query): void
    {
        $query->withSum(['orderItems as sold' => fn (Builder $items) => $items
            ->whereHas('order', fn (Builder $order) => $order->where('status', '!=', OrderStatus::Cancelled))],
            'quantity');
    }

    /** Tickets still available. Needs withSold(); never below zero. */
    public function remaining(): int
    {
        return max(0, $this->quantity - (int) $this->sold);
    }
}
