<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Event;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * @tags Orders
 */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    /**
     * Place an order.
     *
     * `quantities` maps ticket type ids to how many (0-10 each). The tickets are held for 15
     * minutes; pay before `hold_expires_at`. 422 when a type is sold out or has too few left.
     */
    public function store(StoreOrderRequest $request, Event $event): JsonResponse
    {
        $order = $this->orders->place($request->user(), $event, $request->validated('quantities'));

        return (new OrderResource($order->load('orderItems.ticketType')))->response()->setStatusCode(201);
    }

    /**
     * Show an order.
     *
     * Only its buyer (or an admin) can see it.
     */
    public function show(Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return new OrderResource($order->load('orderItems.ticketType', 'tickets.orderItem.ticketType'));
    }

    /**
     * Pay an order (demo).
     *
     * No money moves: the order becomes paid and its tickets are issued, each with a code.
     * 422 when the hold has expired or the order is already paid or cancelled.
     */
    public function pay(Order $order): OrderResource
    {
        Gate::authorize('pay', $order);

        $this->orders->pay($order);

        return new OrderResource($order->fresh()->load('orderItems.ticketType', 'tickets.orderItem.ticketType'));
    }

    /**
     * Cancel an order.
     *
     * Only a pending order; its tickets go back on sale.
     */
    public function cancel(Order $order): OrderResource
    {
        Gate::authorize('cancel', $order);

        $this->orders->cancel($order);

        return new OrderResource($order->fresh()->load('orderItems.ticketType'));
    }

    /**
     * My orders.
     *
     * The signed-in user's orders, newest first, 20 per page.
     */
    public function index(Request $request)
    {
        return OrderResource::collection(
            $request->user()->orders()->with('orderItems.ticketType')->latest()->paginate(20)
        );
    }
}
