@php
    use App\Http\Controllers\EventController;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
    $active = array_filter($filters, fn ($v) => $v !== null && $v !== '');
    $presets = [
        null => __('Any date'),
        'today' => __('Today'),
        'weekend' => __('This weekend'),
        'week' => __('This week'),
        'month' => __('This month'),
    ];
@endphp

<x-layouts.app :title="__('Upcoming events')" wide>
    <form method="GET" action="{{ route('home') }}" class="filter-bar" role="search" aria-label="{{ __('Filter events') }}">
        <div class="filter-fields">
            <div class="filter-search">
                <label for="q" class="visually-hidden">{{ __('Search events') }}</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                       class="form-control" placeholder="{{ __('Search events') }}" maxlength="100">
            </div>

            <div>
                <label for="category" class="visually-hidden">{{ __('Category') }}</label>
                <select id="category" name="category" class="form-select">
                    <option value="">{{ __('All categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ __($category->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="city" class="visually-hidden">{{ __('City') }}</label>
                <select id="city" name="city" class="form-select">
                    <option value="">{{ __('All cities') }}</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected(($filters['city'] ?? null) === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            @if (isset($filters['when']))
                <input type="hidden" name="when" value="{{ $filters['when'] }}">
            @endif

            <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
        </div>

        {{-- Date presets are links: each keeps the other filters and swaps the date. --}}
        <nav class="date-presets" aria-label="{{ __('Date') }}">
            @foreach ($presets as $value => $label)
                @php $isOn = ($filters['when'] ?? null) === ($value ?: null); @endphp
                <a href="{{ route('home', array_filter([...$filters, 'when' => $value ?: null])) }}"
                   @if ($isOn) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </form>

    <div class="list-head">
        <h1>{{ __('Upcoming events') }}</h1>
        <p class="list-count mb-0">
            {{ trans_choice(':count event|:count events', $events->total(), ['count' => $events->total()]) }}
            @if ($active)
                · <a href="{{ route('home') }}">{{ __('Clear filters') }}</a>
            @endif
        </p>
    </div>

    @forelse ($days as $date => $dayEvents)
        @php $day = \Illuminate\Support\Carbon::parse($date, $tz); @endphp
        <section class="day-ticket" aria-labelledby="day-{{ $date }}">
            <div class="day-stub">
                <h2 id="day-{{ $date }}" class="day-date">
                    <span class="day-weekday">{{ $day->translatedFormat('l') }}</span>
                    <span class="day-num">{{ $day->format('j') }}</span>
                    <span class="day-month">{{ $day->translatedFormat('F') }}</span>
                </h2>
            </div>

            <ol class="day-rows">
                @foreach ($dayEvents as $event)
                    <li class="event-row">
                        <time class="event-time" datetime="{{ $event->starts_at->toIso8601String() }}">
                            {{ $event->starts_at->timezone($tz)->format('H:i') }}
                        </time>

                        <div class="event-main">
                            {{-- stretched-link makes the whole row clickable while the link text stays the title. --}}
                            <h3 class="event-title"><a href="{{ route('events.show', $event) }}" class="stretched-link">{{ $event->title }}</a></h3>
                            <p class="event-venue">{{ $event->venue->name }} · {{ $event->venue->city }}</p>
                        </div>

                        <ul class="event-cats" aria-label="{{ __('Categories') }}">
                            @foreach ($event->categories as $category)
                                <li>{{ __($category->name) }}</li>
                            @endforeach
                        </ul>

                        <div class="event-price">
                            @if ($event->ticket_types_min_price !== null)
                                <span class="ticket-field-label">{{ __('From') }}</span>
                                <span class="price">{{ Money::format($event->ticket_types_min_price) }}</span>
                            @else
                                <span class="ticket-field-label">{{ __('Tickets') }}</span>
                                <span class="price price-none">{{ __('Not on sale yet') }}</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    @empty
        <div class="empty-state">
            <h2>{{ $active ? __('No events match these filters.') : __('No upcoming events yet.') }}</h2>
            @if ($active)
                <p>{{ __('Try another date or city, or clear the filters to see everything.') }}</p>
                <a href="{{ route('home') }}" class="btn btn-outline-light">{{ __('Clear filters') }}</a>
            @endif
        </div>
    @endforelse

    @if ($events->hasPages())
        <div class="list-pages">{{ $events->links() }}</div>
    @endif

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
