@php
    use App\Enums\EventStatus;
    use App\Http\Controllers\EventController;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
    $start = $event->starts_at->timezone($tz);
    $end = $event->ends_at?->timezone($tz);
    $ended = ($event->ends_at ?? $event->starts_at)->isPast();
    $cancelled = $event->status === EventStatus::Cancelled;
    // Remaining counts and "last tickets" urgency only make sense while tickets can still be sold.
    // Same rule as OrderService: published and not over (a draft preview is not on sale).
    $onSale = $event->isOnSale();
    // Quantity pickers only for signed-in visitors: a guest's choice would be lost at sign-in.
    $soldOut = $event->ticketTypes->isNotEmpty() && $event->ticketTypes->every(fn ($t) => $t->remaining() === 0);
    $canBuy = $onSale && ! $soldOut && auth()->check();
    // Cheapest ticket still available, for the phone's buy bar.
    $fromPrice = $event->ticketTypes->filter(fn ($t) => $t->remaining() > 0)->min('price');
    // Search result and link preview: when and where first, then the organizer's text.
    $summary = $start->translatedFormat('j F Y, H:i').' · '.$event->venue->name.', '.$event->venue->city.'.'
        .($event->description ? ' '.$event->description : '');
@endphp

<x-layouts.app :title="$event->title" :description="$summary"
               :robots="$event->status === EventStatus::Published ? null : 'noindex'" wide>
    <a href="{{ route('home') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3 5 8l5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        {{ __('All events') }}
    </a>

    {{-- Only the owner and admins can reach a draft or cancelled event (see EventPolicy::view). --}}
    @if ($event->status !== EventStatus::Published)
        <div class="status-banner" role="status">
            <strong>{{ $event->status === EventStatus::Draft ? __('Draft') : __('Cancelled') }}:</strong>
            {{ __('This event is not visible to the public. Only you and admins can see this page.') }}
        </div>
    @endif

    <div class="ticket-shadow ticket-shadow--event">
        <article class="ticket ticket--event" aria-labelledby="event-title">
            <section class="ticket-stub" aria-label="{{ __('When and where') }}">
                <p class="event-date">
                    <span class="ticket-field-label">{{ $start->translatedFormat('l') }}</span>
                    <span class="event-date-num">{{ $start->format('j') }}</span>
                    <span class="ticket-field-label">{{ $start->translatedFormat('F Y') }}</span>
                </p>

                <div>
                    <span class="ticket-field-label">{{ __('Time') }}</span>
                    <span class="stub-value serial">
                        <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $start->format('H:i') }}</time>
                        @if ($end)
                            – <time datetime="{{ $event->ends_at->toIso8601String() }}">{{ $end->isSameDay($start) ? $end->format('H:i') : $end->format('d.m H:i') }}</time>
                        @endif
                    </span>
                </div>

                <div>
                    <span class="ticket-field-label">{{ __('Venue') }}</span>
                    <p class="stub-value">{{ $event->venue->name }}</p>
                    <p class="stub-muted">{{ $event->venue->address }} · {{ $event->venue->city }}</p>
                </div>

                @if ($event->categories->isNotEmpty())
                    <div>
                        <span class="ticket-field-label" id="cats-label">{{ __('Category') }}</span>
                        <ul class="event-cats stub-cats" aria-labelledby="cats-label">
                            @foreach ($event->categories as $category)
                                <li>{{ __($category->name) }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="stub-serial">
                    <div>
                        <span class="ticket-field-label">{{ __('Event no.') }}</span>
                        <span class="serial">E-{{ str_pad($event->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </section>

            <div class="ticket-body">
                <h1 id="event-title" class="event-heading">{{ $event->title }}</h1>

                @if ($event->description)
                    {{-- e() escapes HTML first, then nl2br keeps the organizer's line breaks. --}}
                    <p class="event-description">{!! nl2br(e($event->description)) !!}</p>
                @endif

                <section class="ticket-types" aria-labelledby="types-title">
                    <h2 id="types-title">{{ __('Ticket types') }}</h2>

                    {{-- One form around all rows: quantities[type id] = how many. --}}
                    <form method="POST" action="{{ route('orders.store', $event) }}" id="order-form" novalidate>
                    @csrf
                    @error('quantities')
                        <p class="order-error" role="alert">{{ $message }}</p>
                    @enderror

                    @forelse ($event->ticketTypes as $type)
                        @php $left = $type->remaining(); @endphp
                        <div @class(['type-row', 'is-sold-out' => $onSale && $left === 0, 'has-qty' => $canBuy])>
                            <span class="type-name">{{ $type->name }}</span>
                            <span class="type-left">
                                @if (! $onSale)
                                @elseif ($left === 0)
                                    <strong class="text-sold-out">{{ __('Sold out') }}</strong>
                                @elseif ($left <= 20)
                                    <strong class="text-low">{{ trans_choice('Last :count ticket|Last :count tickets', $left, ['count' => $left]) }}</strong>
                                @else
                                    {{ __(':count left', ['count' => $left]) }}
                                @endif
                            </span>
                            <span class="type-price">{{ Money::format($type->price) }}</span>
                            @if ($canBuy)
                                <span class="type-qty">
                                    @if ($left > 0)
                                        <label for="qty-{{ $type->id }}" class="visually-hidden">{{ __('How many :type tickets', ['type' => $type->name]) }}</label>
                                        <select id="qty-{{ $type->id }}" name="quantities[{{ $type->id }}]"
                                                @class(['form-select', 'is-invalid' => $errors->has('quantities.'.$type->id)])
                                                @error('quantities.'.$type->id) aria-invalid="true" aria-describedby="qty-{{ $type->id }}-error" @enderror>
                                            @foreach (range(0, min(\App\Services\OrderService::MAX_PER_TYPE, $left)) as $n)
                                                <option value="{{ $n }}" @selected((int) old('quantities.'.$type->id, 0) === $n)>{{ $n }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </span>
                            @endif
                            @error('quantities.'.$type->id)
                                <p id="qty-{{ $type->id }}-error" class="order-error type-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    @empty
                        <p class="types-note">{{ __('No ticket types yet.') }}</p>
                    @endforelse

                    @if ($onSale && $soldOut)
                        <p class="types-note">{{ __('All tickets are sold out.') }}</p>
                    @elseif ($onSale && $event->ticketTypes->isNotEmpty())
                        <div class="order-actions">
                            @auth
                                <button type="submit" class="btn btn-primary">{{ __('Continue to order') }}</button>
                                <p class="types-note mb-0">{{ __('Tickets are held for :minutes minutes while you pay.', ['minutes' => \App\Models\Order::HOLD_MINUTES]) }}</p>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary">{{ __('Sign in to buy tickets') }}</a>
                                <p class="types-note mb-0">{{ __('No account?') }} <a href="{{ route('register') }}">{{ __('Create one') }}</a></p>
                            @endauth
                        </div>
                    @endif
                    </form>

                    @if (! $onSale && $event->ticketTypes->isNotEmpty())
                        <p class="types-note">
                            @if ($cancelled)
                                {{ __('This event was cancelled; no tickets are sold.') }}
                            @elseif ($ended)
                                {{ __('This event has ended.') }}
                            @else
                                {{ __('Sales open when the event is published.') }}
                            @endif
                        </p>
                    @endif
                </section>
            </div>
        </article>
    </div>

    @if ($onSale && $fromPrice !== null)
        <div class="buy-bar" data-buy-bar>
            <span><span class="ticket-field-label">{{ __('From') }}</span> <strong>{{ Money::format($fromPrice) }}</strong></span>
            <a href="#types-title" class="btn btn-primary">{{ __('Get tickets') }}</a>
        </div>
    @endif

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
