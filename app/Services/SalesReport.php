<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Http\Controllers\EventController;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Sales between two days (inclusive, Turkish time), counted on the moment of payment.
 * Only paid orders are sales; pending, expired and cancelled orders are not money.
 */
class SalesReport
{
    public readonly Carbon $from;

    public readonly Carbon $to;

    public function __construct(Carbon $fromDay, Carbon $toDay)
    {
        $tz = EventController::DISPLAY_TZ;
        $this->from = $fromDay->copy()->timezone($tz)->startOfDay();
        $this->to = $toDay->copy()->timezone($tz)->endOfDay();
    }

    /** @return array{revenue: int, orders: int, tickets: int, average: int} */
    public function summary(): array
    {
        $orders = $this->paidOrders()->selectRaw('COUNT(*) as orders, COALESCE(SUM(total_amount), 0) as revenue')->first();
        $tickets = (int) $this->items()->sum('order_items.quantity');

        return [
            'revenue' => (int) $orders->revenue,
            'orders' => (int) $orders->orders,
            'tickets' => $tickets,
            'average' => $orders->orders > 0 ? intdiv((int) $orders->revenue, (int) $orders->orders) : 0,
        ];
    }

    /**
     * Revenue per day, every day of the range present (zero days too), keyed Y-m-d.
     * Grouped in PHP so the Turkish-time day boundary works the same on every database.
     *
     * @return Collection<string, int>
     */
    public function daily(): Collection
    {
        $days = collect();
        for ($day = $this->from->copy(); $day->lte($this->to); $day->addDay()) {
            $days[$day->format('Y-m-d')] = 0;
        }

        $this->paidOrders()->get(['total_amount', 'paid_at'])->each(function (Order $order) use ($days) {
            $key = $order->paid_at->timezone(EventController::DISPLAY_TZ)->format('Y-m-d');
            $days[$key] += $order->total_amount;
        });

        return $days;
    }

    /** One row per event that sold something in the range, biggest revenue first. */
    public function byEvent(): Collection
    {
        return $this->items()
            ->join('ticket_types', 'ticket_types.id', '=', 'order_items.ticket_type_id')
            ->join('events', 'events.id', '=', 'ticket_types.event_id')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->groupBy('events.id', 'events.title', 'events.starts_at', 'users.id', 'users.name', 'users.email')
            ->orderByDesc('revenue')
            ->get([
                'events.id', 'events.title', 'events.starts_at',
                'users.id as organizer_id', 'users.name as organizer', 'users.email as organizer_email',
                DB::raw('SUM(order_items.quantity) as tickets'),
                DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'),
            ])
            ->map(fn ($row) => [
                'id' => $row->id,
                'title' => $row->title,
                'starts_at' => Carbon::parse($row->starts_at, 'UTC'),
                'organizer_id' => (int) $row->organizer_id,
                // Masked in demo mode for people who really signed up.
                'organizer' => (new User)->forceFill([
                    'id' => $row->organizer_id, 'name' => $row->organizer, 'email' => $row->organizer_email,
                ])->shownName(),
                'tickets' => (int) $row->tickets,
                'revenue' => (int) $row->revenue,
            ]);
    }

    /** One row per organizer, summed from byEvent(). */
    public function byOrganizer(): Collection
    {
        return $this->byEvent()
            ->groupBy('organizer_id')
            ->map(fn (Collection $rows) => [
                'organizer' => $rows->first()['organizer'],
                'events' => $rows->count(),
                'tickets' => $rows->sum('tickets'),
                'revenue' => $rows->sum('revenue'),
            ])
            ->sortByDesc('revenue')
            ->values();
    }

    private function paidOrders()
    {
        return Order::query()
            ->where('status', OrderStatus::Paid)
            ->whereBetween('paid_at', [$this->from->copy()->utc(), $this->to->copy()->utc()]);
    }

    private function items()
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', OrderStatus::Paid->value)
            ->whereBetween('orders.paid_at', [$this->from->copy()->utc(), $this->to->copy()->utc()]);
    }
}
