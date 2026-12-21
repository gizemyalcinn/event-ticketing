<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Event;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    // Laravel builds the service and passes it in ("dependency injection").
    public function __construct(private OrderService $orders) {}

    public function store(StoreOrderRequest $request, Event $event): RedirectResponse
    {
        $order = $this->orders->place($request->user(), $event, $request->validated('quantities'));

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load('orderItems.ticketType.event.venue', 'orderItems.tickets');

        return view('orders.show', ['order' => $order]);
    }

    public function pay(Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        $this->orders->pay($order);

        return redirect()->route('tickets.index')->with('status', __('Payment received. Your tickets are below.'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $this->orders->cancel($order);

        $event = $order->orderItems()->first()->ticketType->event;

        return redirect()->route('events.show', $event)->with('status', __('Order cancelled. The tickets are back on sale.'));
    }
}
