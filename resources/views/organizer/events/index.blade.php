@php
    use App\Enums\EventStatus;
    use App\Http\Controllers\EventController;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
@endphp

<x-layouts.app :title="__('My events')" wide>
    <div class="list-head">
        <h1>{{ __('My events') }}</h1>
        <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">{{ __('New event') }}</a>
    </div>

    @foreach (['upcoming' => $upcoming, 'past' => $past] as $group => $events)
        @continue($group === 'past' && $events->isEmpty())

        @if ($group === 'past')
            <h2 class="past-heading">{{ __('Finished events') }}</h2>
        @endif

        @forelse ($events as $event)
            @php
                $start = $event->starts_at->timezone($tz);
                $sold = (int) $event->ticketTypes->sum('sold');
                $capacity = (int) $event->ticketTypes->sum('quantity');
                $revenue = $event->ticketTypes->sum(fn ($t) => (int) $t->sold * $t->price);
            @endphp
            <section class="day-ticket manage-row @if ($group === 'past') is-past @endif" aria-labelledby="manage-{{ $event->id }} manage-date-{{ $event->id }}">
                <div class="day-stub">
                    <p class="day-date" id="manage-date-{{ $event->id }}">
                        <span class="day-weekday">{{ $start->translatedFormat('l') }}</span>
                        <span class="day-num">{{ $start->format('j') }}</span>
                        <span class="day-month">{{ $start->translatedFormat('F Y') }}</span>
                    </p>
                </div>

                <div class="day-rows manage-body">
                    <div class="manage-main">
                        <h2 id="manage-{{ $event->id }}" class="event-title">
                            <a href="{{ route('organizer.events.edit', $event) }}">{{ $event->title }}</a>
                        </h2>
                        <p class="event-venue">
                            {{ $start->format('H:i') }} · {{ $event->venue->name }}, {{ $event->venue->city }}
                            @if ($showOwner) · {{ $event->user->shownName() }} @endif
                        </p>
                    </div>

                    <p class="manage-status">
                        <span class="status-tag status-tag--{{ $event->status->value }}">{{ __($event->status->name) }}</span>
                    </p>

                    <p class="manage-figure">
                        <span class="ticket-field-label">{{ __('Sold') }}</span>
                        @if ($capacity > 0)
                            <span class="manage-num">{{ $sold }} / {{ $capacity }}</span>
                        @else
                            <span class="manage-none">{{ __('No ticket types') }}</span>
                        @endif
                    </p>

                    <p class="manage-figure">
                        <span class="ticket-field-label">{{ __('Revenue') }}</span>
                        <span class="manage-num">{{ Money::format($revenue) }}</span>
                    </p>
                </div>
            </section>
        @empty
            <div class="empty-state">
                <h2>{{ __('You have no upcoming events.') }}</h2>
                <p>{{ __('Create an event as a draft, add ticket types, then publish it to start selling.') }}</p>
                <a href="{{ route('organizer.events.create') }}" class="btn btn-outline-light">{{ __('New event') }}</a>
            </div>
        @endforelse
    @endforeach

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
