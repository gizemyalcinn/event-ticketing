@php
    use App\Enums\OrderStatus;
    use App\Http\Controllers\EventController;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
    $event = $order->orderItems->first()->ticketType->event;
    $start = $event->starts_at->timezone($tz);
    $expired = $order->isExpired();
    $payable = $order->status === OrderStatus::Pending && ! $expired;
    $mine = auth()->id() === $order->user_id;
@endphp

<x-layouts.app :title="__('Order').' S-'.str_pad($order->id, 4, '0', STR_PAD_LEFT)">
    <x-ticket :title="__('Your order')" :form-no="'S-'.str_pad($order->id, 4, '0', STR_PAD_LEFT)" :date="$order->created_at">
        <x-slot:stub>
            <div class="order-event">
                <span class="ticket-field-label">{{ __('Event') }}</span>
                <a href="{{ route('events.show', $event) }}" class="order-event-title">{{ $event->title }}</a>
                <p class="order-event-meta">{{ $start->translatedFormat('j F l, H:i') }} · {{ $event->venue->name }}, {{ $event->venue->city }}</p>
            </div>

            @if ($payable)
                <div>
                    <span class="ticket-field-label">{{ __('Held until') }}</span>
                    <span class="serial hold-until">
                        <time datetime="{{ $order->holdExpiresAt()->toIso8601String() }}">{{ $order->holdExpiresAt()->timezone($tz)->format('H:i') }}</time>
                    </span>
                </div>
            @endif
        </x-slot:stub>

        <h2 class="order-heading">{{ __('Tickets') }}</h2>

        <dl class="order-lines">
            @foreach ($order->orderItems as $item)
                <div class="order-line">
                    <dt>{{ $item->ticketType->name }} <span class="order-qty">× {{ $item->quantity }}</span></dt>
                    <dd>{{ Money::format($item->unit_price * $item->quantity) }}</dd>
                </div>
            @endforeach
            <div class="order-line order-total">
                <dt>{{ __('Total') }}</dt>
                <dd>{{ Money::format($order->total_amount) }}</dd>
            </div>
        </dl>

        @error('order')
            <p class="order-error" role="alert">{{ $message }}</p>
        @enderror

        @if ($payable && $mine)
            <p class="demo-pay-note">{{ __('This is a demo payment: no card details are asked and no money moves.') }}</p>

            <form method="POST" action="{{ route('orders.pay', $order) }}">
                @csrf
                <button type="submit" class="btn btn-primary w-100">{{ __('Pay :amount (demo)', ['amount' => Money::format($order->total_amount)]) }}</button>
            </form>

            <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-2"
                  data-confirm="{{ __('Cancel this order? The tickets held for you go back on sale.') }}">
                @csrf
                <button type="submit" class="btn btn-link order-cancel w-100">{{ __('Cancel order') }}</button>
            </form>
        @elseif ($payable)
            {{-- An admin looking at someone else's unpaid order: read only. --}}
            <p class="order-state">{{ __('Awaiting payment until :time.', ['time' => $order->holdExpiresAt()->timezone($tz)->format('H:i')]) }}</p>
        @elseif ($order->status === OrderStatus::Paid)
            <p class="order-state">{{ __('Paid.') }}</p>
            @if ($mine)
                <a href="{{ route('tickets.index') }}" class="btn btn-primary w-100">{{ __('Show my tickets') }}</a>
            @endif
        @else
            <p class="order-state">{{ $expired ? __('The hold has expired, so these tickets were released.') : __('This order was cancelled.') }}</p>
            <a href="{{ route('events.show', $event) }}" class="btn btn-primary w-100">{{ __('Back to the event') }}</a>
        @endif
    </x-ticket>

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
