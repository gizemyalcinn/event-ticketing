@php
    use App\Http\Controllers\EventController;
    use App\Support\Qr;

    $tz = EventController::DISPLAY_TZ;
@endphp

<x-layouts.app :title="__('My tickets')" wide>
    <div class="list-head">
        <h1>{{ __('My tickets') }}</h1>
    </div>

    @forelse ($upcoming as $tickets)
        @php
            $event = $tickets->first()->orderItem->ticketType->event;
            $start = $event->starts_at->timezone($tz);
        @endphp
        <section class="day-ticket pass" aria-labelledby="pass-{{ $event->id }}">
            <div class="day-stub">
                <p class="day-date">
                    <span class="day-weekday">{{ $start->translatedFormat('l') }}</span>
                    <span class="day-num">{{ $start->format('j') }}</span>
                    <span class="day-month">{{ $start->translatedFormat('F') }}</span>
                </p>
                <p class="pass-time serial">{{ $start->format('H:i') }}</p>
            </div>

            <div class="day-rows pass-body">
                <div class="pass-head">
                    <h2 id="pass-{{ $event->id }}" class="event-title"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>
                    <p class="event-venue">{{ $event->venue->name }} · {{ $event->venue->address }}, {{ $event->venue->city }}</p>
                </div>

                <ul class="pass-list">
                    @foreach ($tickets as $ticket)
                        <li class="pass-item">
                            {{-- The QR holds only the code; check-in looks the code up. --}}
                            <div class="pass-qr" role="img" aria-label="{{ __('QR code for :code', ['code' => $ticket->code]) }}">{!! Qr::svg($ticket->code) !!}</div>
                            <div>
                                <span class="ticket-field-label">{{ $ticket->orderItem->ticketType->name }}</span>
                                <span class="pass-code">{{ $ticket->code }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @empty
        <div class="empty-state">
            <h2>{{ __('You have no upcoming tickets.') }}</h2>
            <p>{{ __('Tickets you buy appear here with a code to show at the door.') }}</p>
            <a href="{{ route('home') }}" class="btn btn-outline-light">{{ __('Browse events') }}</a>
        </div>
    @endforelse

    @if ($past->isNotEmpty())
        <h2 class="past-heading">{{ __('Past events') }}</h2>
        <ul class="past-list">
            @foreach ($past as $tickets)
                @php $event = $tickets->first()->orderItem->ticketType->event; @endphp
                <li>
                    <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                    <span>{{ $event->starts_at->timezone($tz)->format('d.m.Y') }} · {{ trans_choice(':count ticket|:count tickets', $tickets->count(), ['count' => $tickets->count()]) }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
