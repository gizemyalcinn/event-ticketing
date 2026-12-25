<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * The rules for moving an event between draft, published and cancelled, and for changing its
 * ticket types once people may have bought them. Each rule protects buyers: nothing an organizer
 * does here may take away a ticket someone already holds.
 */
class EventLifecycle
{
    /** Draft -> published: needs something to sell and a start still ahead. */
    public function publish(Event $event): void
    {
        $this->expectStatus($event, EventStatus::Draft);

        if (! $event->ticketTypes()->exists()) {
            $this->fail(__('Add at least one ticket type before publishing.'));
        }

        if ($event->starts_at->isPast()) {
            $this->fail(__('Set a start time in the future before publishing.'));
        }

        $event->update(['status' => EventStatus::Published]);
        AuditLog::record('event.published', $event);
    }

    /** Published -> draft: only while nobody holds a ticket. */
    public function unpublish(Event $event): void
    {
        $this->expectStatus($event, EventStatus::Published);

        if ($this->ordersHoldingStock($event)->exists()) {
            $this->fail(__('Tickets are already sold or held, so the event can only be cancelled.'));
        }

        $event->update(['status' => EventStatus::Draft]);
        AuditLog::record('event.unpublished', $event);
    }

    /**
     * Published -> cancelled. Sales stop and unpaid orders are cancelled so they cannot be paid.
     * Paid tickets stay with their buyers (refunds are outside this demo).
     */
    public function cancel(Event $event): void
    {
        $this->expectStatus($event, EventStatus::Published);

        DB::transaction(function () use ($event) {
            $event->update(['status' => EventStatus::Cancelled]);

            $cancelledOrders = Order::query()
                ->where('status', OrderStatus::Pending)
                ->whereHas('orderItems.ticketType', fn ($q) => $q->where('event_id', $event->id))
                ->update(['status' => OrderStatus::Cancelled]);

            AuditLog::record('event.cancelled', $event, ['unpaid_orders_cancelled' => $cancelledOrders]);
        });
    }

    /** Only a draft that never had an order can be deleted; anything else is history. */
    public function delete(Event $event): void
    {
        $this->expectStatus($event, EventStatus::Draft);

        if (OrderItem::whereHas('ticketType', fn ($q) => $q->where('event_id', $event->id))->exists()) {
            $this->fail(__('This event has orders, so it cannot be deleted.'));
        }

        DB::transaction(function () use ($event) {
            $event->categories()->detach();
            $event->ticketTypes()->delete();
            $event->delete();

            AuditLog::record('event.deleted', $event, ['title' => $event->title]);
        });
    }

    /** Capacity may grow freely but never drop below what is already sold or held. */
    public function updateTicketType(TicketType $type, array $attributes): void
    {
        DB::transaction(function () use ($type, $attributes) {
            // Same lock as a purchase: a buyer cannot slip in between our check and our write.
            $locked = TicketType::withSold()->whereKey($type->id)->lockForUpdate()->firstOrFail();

            if ($attributes['quantity'] < (int) $locked->sold) {
                throw ValidationException::withMessages(['quantity' => __(':count tickets are already sold or held; the quantity cannot be lower.', ['count' => (int) $locked->sold])]);
            }

            $type->update($attributes);
        });
    }

    public function deleteTicketType(TicketType $type): void
    {
        if ($type->orderItems()->exists()) {
            $this->fail(__('This ticket type has orders, so it cannot be deleted.'));
        }

        $type->delete();
    }

    private function ordersHoldingStock(Event $event)
    {
        return Order::query()
            ->holdingStock()
            ->whereHas('orderItems.ticketType', fn ($q) => $q->where('event_id', $event->id));
    }

    private function expectStatus(Event $event, EventStatus $status): void
    {
        if ($event->status !== $status) {
            $this->fail(__('This action is not possible for an event that is :status.', ['status' => __($event->status->name)]));
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['event' => $message]);
    }
}
