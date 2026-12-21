<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Placing, paying and cancelling orders.
 *
 * The stock race: two people press "buy" for the last ticket at the same moment. Without care,
 * both read "1 left", both insert an order, and 2 tickets are sold for 1 seat. The fix is to do the
 * check and the insert inside one transaction while holding a row lock on the ticket type
 * (SELECT ... FOR UPDATE). The second buyer's lock waits until the first one commits, and only then
 * counts what is sold, so it sees 0 left.
 */
class OrderService
{
    public const MAX_PER_TYPE = 10;

    /**
     * @param  array<int|string, int|string|null>  $quantities  ticket_type_id => quantity (0 = none)
     */
    public function place(User $user, Event $event, array $quantities): Order
    {
        $wanted = collect($quantities)->map(fn ($q) => (int) $q)->filter(fn (int $q) => $q > 0);

        if ($wanted->isEmpty()) {
            throw ValidationException::withMessages(['quantities' => __('Choose at least one ticket.')]);
        }

        if (! $event->isOnSale()) {
            throw ValidationException::withMessages(['quantities' => __('Tickets for this event are not on sale.')]);
        }

        return DB::transaction(function () use ($user, $event, $wanted) {
            // 1. Lock the chosen ticket types. Always in id order: if two buyers lock rows in
            //    different orders, each can end up waiting for the other forever (a deadlock).
            $types = TicketType::query()
                ->where('event_id', $event->id)
                ->whereKey($wanted->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($types->count() !== $wanted->count()) {
                throw ValidationException::withMessages(['quantities' => __('Choose ticket types of this event.')]);
            }

            // 2. Only now count what is taken. Anyone else buying these types is waiting on our lock.
            $sold = OrderItem::query()
                ->whereIn('ticket_type_id', $types->keys())
                ->whereHas('order', fn ($order) => $order->holdingStock())
                ->groupBy('ticket_type_id')
                ->selectRaw('ticket_type_id, SUM(quantity) AS sold')
                ->pluck('sold', 'ticket_type_id');

            $errors = [];
            foreach ($wanted as $typeId => $quantity) {
                $left = max(0, $types[$typeId]->quantity - (int) ($sold[$typeId] ?? 0));

                if ($quantity > self::MAX_PER_TYPE) {
                    $errors["quantities.$typeId"] = __('At most :max tickets per type.', ['max' => self::MAX_PER_TYPE]);
                } elseif ($quantity > $left) {
                    $errors["quantities.$typeId"] = $left === 0
                        ? __(':type is sold out.', ['type' => $types[$typeId]->name])
                        : __('Only :count :type tickets are left.', ['count' => $left, 'type' => $types[$typeId]->name]);
                }
            }

            if ($errors) {
                // Throwing inside the transaction rolls it back and releases the locks.
                throw ValidationException::withMessages($errors);
            }

            // 3. Write the order. Prices are copied onto the items: a later price change must not
            //    change what this buyer agreed to pay.
            $order = $user->orders()->create([
                'status' => OrderStatus::Pending,
                'total_amount' => $wanted->map(fn (int $q, $typeId) => $q * $types[$typeId]->price)->sum(),
            ]);

            foreach ($wanted as $typeId => $quantity) {
                $order->orderItems()->create([
                    'ticket_type_id' => $typeId,
                    'quantity' => $quantity,
                    'unit_price' => $types[$typeId]->price,
                ]);
            }

            return $order;
        });
    }

    /** The demo payment: marks a pending order paid and issues one ticket per seat. */
    public function pay(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            // Lock the order itself so a double click cannot pay it (and issue tickets) twice.
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            // (An expired order is not updated here: throwing rolls the transaction back anyway.
            // Its tickets are already free, and orders:expire tidies the status.)
            if ($order->status !== OrderStatus::Pending || $order->isExpired()) {
                throw ValidationException::withMessages(['order' => $order->status === OrderStatus::Paid
                    ? __('This order is already paid.')
                    : __('This order has expired or was cancelled; its tickets were released.')]);
            }

            // The organizer may have cancelled the event while this order waited.
            if (! $order->orderItems->first()->ticketType->event->isOnSale()) {
                throw ValidationException::withMessages(['order' => __('Tickets for this event are not on sale.')]);
            }

            $order->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);

            foreach ($order->orderItems as $item) {
                for ($i = 0; $i < $item->quantity; $i++) {
                    $item->tickets()->create(['code' => Ticket::generateCode()]);
                }
            }

            return $order;
        });
    }

    /** The buyer gives up a pending order; its tickets go back on sale at once. */
    public function cancel(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::Pending) {
                throw ValidationException::withMessages(['order' => __('Only an unpaid order can be cancelled.')]);
            }

            $order->update(['status' => OrderStatus::Cancelled]);

            return $order;
        });
    }

    /** Marks pending orders past their hold as cancelled. Stock is already free; this tidies the status. */
    public function expireStale(): int
    {
        return Order::query()->expired()->update(['status' => OrderStatus::Cancelled]);
    }
}
