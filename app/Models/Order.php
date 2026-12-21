<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;

class Order extends Model
{
    /** A pending (unpaid) order holds its tickets for this many minutes, then lets them go. */
    public const HOLD_MINUTES = 15;

    protected $fillable = ['user_id', 'status', 'total_amount', 'paid_at'];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** The tickets issued for this order (through its items); empty until it is paid. */
    public function tickets(): HasManyThrough
    {
        return $this->hasManyThrough(Ticket::class, OrderItem::class);
    }

    /**
     * Orders whose tickets are taken: paid ones, and pending ones still inside the hold window.
     * This is the single rule for "sold" used by the detail page and by the purchase check.
     */
    public function scopeHoldingStock(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('status', OrderStatus::Paid)
            ->orWhere(fn (Builder $q) => $q
                ->where('status', OrderStatus::Pending)
                ->where('created_at', '>=', now()->subMinutes(self::HOLD_MINUTES))));
    }

    /** Pending orders past the hold window (their tickets are already free again). */
    public function scopeExpired(Builder $query): void
    {
        $query->where('status', OrderStatus::Pending)
            ->where('created_at', '<', now()->subMinutes(self::HOLD_MINUTES));
    }

    public function holdExpiresAt(): Carbon
    {
        return $this->created_at->copy()->addMinutes(self::HOLD_MINUTES);
    }

    public function isExpired(): bool
    {
        return $this->status === OrderStatus::Pending && $this->holdExpiresAt()->isPast();
    }
}
