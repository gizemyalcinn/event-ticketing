@php
    use App\Http\Controllers\EventController;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
    $range = ['from' => $report->from->format('Y-m-d'), 'to' => $report->to->format('Y-m-d')];

    // Daily revenue columns: one series, so no legend; the heading says what is plotted.
    $w = 720; $h = 220; $padL = 56; $padB = 28; $padT = 22;
    $plotW = $w - $padL; $plotH = $h - $padB - $padT;
    $max = max(1, $daily->max());
    // A clean top for the axis: 1, 2 or 5 times a power of ten, in lira.
    $lira = $max / 100;
    $pow = 10 ** floor(log10(max(1, $lira)));
    $top = collect([1, 2, 5, 10])->map(fn ($m) => $m * $pow)->first(fn ($v) => $v >= $lira) * 100;
    $slot = $plotW / max(1, $daily->count());
    $barW = min(24, $slot - 2); // capped thickness, 2px surface gap at least
    $peakDay = $daily->search($daily->max());
    $labelEvery = (int) ceil($daily->count() / 6); // about six dates along the axis
@endphp

<x-layouts.app :title="__('Sales report')" wide>
    <div class="list-head">
        <h1>{{ __('Sales report') }}</h1>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-bar" aria-label="{{ __('Date range') }}">
        <div class="filter-fields filter-fields--range">
            <div>
                <label for="from" class="filter-label">{{ __('From') }}</label>
                <input id="from" type="date" name="from" value="{{ $range['from'] }}" class="form-control @error('from') is-invalid @enderror">
            </div>
            <div>
                <label for="to" class="filter-label">{{ __('To') }}</label>
                <input id="to" type="date" name="to" value="{{ $range['to'] }}" class="form-control @error('to') is-invalid @enderror"
                       @error('to') aria-describedby="to-error" aria-invalid="true" @enderror>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Show') }}</button>
        </div>
        @error('to') <p id="to-error" class="filter-error" role="alert">{{ $message }}</p> @enderror
    </form>

    <div class="ticket-shadow ticket-shadow--report">
        <div class="ticket ticket--report">
            <section class="ticket-stub" aria-label="{{ __('Summary') }}">
                <div class="report-figure report-figure--lead">
                    <span class="ticket-field-label">{{ __('Revenue') }}</span>
                    <span class="serial">{{ Money::format($summary['revenue']) }}</span>
                </div>
                <div class="report-figures">
                    <div class="report-figure">
                        <span class="ticket-field-label">{{ __('Tickets') }}</span>
                        <span class="stub-value">{{ number_format($summary['tickets'], 0, ',', '.') }}</span>
                    </div>
                    <div class="report-figure">
                        <span class="ticket-field-label">{{ __('Orders') }}</span>
                        <span class="stub-value">{{ number_format($summary['orders'], 0, ',', '.') }}</span>
                    </div>
                    <div class="report-figure">
                        <span class="ticket-field-label">{{ __('Average order') }}</span>
                        <span class="stub-value">{{ Money::format($summary['average']) }}</span>
                    </div>
                </div>

                <a href="{{ route('admin.reports.export', $range) }}" class="btn btn-stub">{{ __('Download CSV') }}</a>

                <div class="stub-serial">
                    <div>
                        <span class="ticket-field-label">{{ __('From') }}</span>
                        <span class="serial">{{ $report->from->format('d.m.Y') }}</span>
                    </div>
                    <div class="text-end">
                        <span class="ticket-field-label">{{ __('To') }}</span>
                        <span class="serial">{{ $report->to->format('d.m.Y') }}</span>
                    </div>
                </div>
            </section>

            <div class="ticket-body">
                <section aria-labelledby="daily-heading">
                    <h2 id="daily-heading" class="report-heading">{{ __('Revenue per day') }}</h2>

                    @if ($summary['orders'] === 0)
                        <p class="types-note">{{ __('No paid orders in this range.') }}</p>
                    @else
                        <figure class="daily-chart">
                            <svg viewBox="0 0 {{ $w }} {{ $h }}" role="img" aria-labelledby="daily-heading daily-desc">
                                <desc id="daily-desc">{{ __('Columns, one per day. The table under the chart lists every value.') }}</desc>

                                {{-- Recessive grid: baseline, middle and top. --}}
                                @foreach ([0, $top / 2, $top] as $tick)
                                    @php $y = $padT + $plotH - $plotH * $tick / $top; @endphp
                                    <line x1="{{ $padL }}" x2="{{ $w }}" y1="{{ $y }}" y2="{{ $y }}" class="chart-grid"/>
                                    <text x="{{ $padL - 8 }}" y="{{ $y + 4 }}" class="chart-axis" text-anchor="end">{{ Money::format((int) $tick) }}</text>
                                @endforeach

                                @foreach ($daily as $day => $amount)
                                    @php
                                        $i = $loop->index;
                                        $x = $padL + $i * $slot + ($slot - $barW) / 2;
                                        $bh = $plotH * $amount / $top;
                                        $y = $padT + $plotH - $bh;
                                        $r = min(4, $bh, $barW / 2);
                                        $date = \Illuminate\Support\Carbon::parse($day);
                                    @endphp
                                    <g class="chart-col">
                                        <title>{{ $date->translatedFormat('j F l') }}: {{ Money::format($amount) }}</title>
                                        <rect x="{{ $padL + $i * $slot }}" y="{{ $padT }}" width="{{ $slot }}" height="{{ $plotH }}" class="chart-hit"/>
                                        @if ($amount > 0)
                                            {{-- 4px rounded data end, square at the baseline. --}}
                                            <path class="chart-bar" d="M{{ $x }},{{ $padT + $plotH }} V{{ $y + $r }} Q{{ $x }},{{ $y }} {{ $x + $r }},{{ $y }} H{{ $x + $barW - $r }} Q{{ $x + $barW }},{{ $y }} {{ $x + $barW }},{{ $y + $r }} V{{ $padT + $plotH }} Z"/>
                                        @endif
                                        @if ($day === $peakDay)
                                            <text x="{{ $x + $barW / 2 }}" y="{{ $y - 6 }}" class="chart-label" text-anchor="middle">{{ Money::format($amount) }}</text>
                                        @endif
                                        @if ($i % $labelEvery === 0)
                                            <text x="{{ $x + $barW / 2 }}" y="{{ $h - 8 }}" class="chart-axis" text-anchor="middle">{{ $date->format('d.m') }}</text>
                                        @endif
                                    </g>
                                @endforeach
                            </svg>
                        </figure>

                        <details class="report-table-toggle">
                            <summary>{{ __('Show as a table') }}</summary>
                            <table class="report-table">
                                <thead><tr><th scope="col">{{ __('Day') }}</th><th scope="col" class="num">{{ __('Revenue') }}</th></tr></thead>
                                <tbody>
                                    @foreach ($daily as $day => $amount)
                                        <tr><td>{{ \Illuminate\Support\Carbon::parse($day)->translatedFormat('j F, l') }}</td><td class="num">{{ Money::format($amount) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </details>
                    @endif
                </section>

                @if ($events->isNotEmpty())
                    <section class="report-section" aria-labelledby="events-heading">
                        <h2 id="events-heading" class="report-heading">{{ __('By event') }}</h2>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Event') }}</th>
                                    <th scope="col">{{ __('Organizer') }}</th>
                                    <th scope="col" class="num">{{ __('Tickets') }}</th>
                                    <th scope="col" class="num">{{ __('Revenue') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($events as $row)
                                    <tr>
                                        <td>
                                            <a href="{{ route('organizer.events.edit', $row['id']) }}">{{ $row['title'] }}</a>
                                            <span class="report-sub">{{ $row['starts_at']->timezone($tz)->format('d.m.Y') }}</span>
                                        </td>
                                        <td>{{ $row['organizer'] }}</td>
                                        <td class="num">{{ $row['tickets'] }}</td>
                                        <td class="num">{{ Money::format($row['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>

                    <section class="report-section" aria-labelledby="organizers-heading">
                        <h2 id="organizers-heading" class="report-heading">{{ __('By organizer') }}</h2>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Organizer') }}</th>
                                    <th scope="col" class="num">{{ __('Events') }}</th>
                                    <th scope="col" class="num">{{ __('Tickets') }}</th>
                                    <th scope="col" class="num">{{ __('Revenue') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($organizers as $row)
                                    <tr>
                                        <td>{{ $row['organizer'] }}</td>
                                        <td class="num">{{ $row['events'] }}</td>
                                        <td class="num">{{ $row['tickets'] }}</td>
                                        <td class="num">{{ Money::format($row['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>
                @endif
            </div>
        </div>
    </div>

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif
</x-layouts.app>
