@php
    use App\Http\Controllers\EventController;

    $tz = EventController::DISPLAY_TZ;
    $start = $event->starts_at->timezone($tz);
    $last = session('check_in');
@endphp

<x-layouts.app :title="__('Check-in').' · '.$event->title">
    <a href="{{ route('organizer.events.edit', $event) }}" class="back-link">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2.5 4.5 7 9 11.5"/></svg>
        {{ __('Edit event') }}
    </a>

    <x-ticket class="ticket-shadow--door" :title="__('Check-in')" :form-no="'E-'.str_pad($event->id, 4, '0', STR_PAD_LEFT)" :date="$event->starts_at">
        <x-slot:stub>
            <div class="door-event">
                <span class="ticket-field-label">{{ __('Event') }}</span>
                <span class="stub-value">{{ $event->title }}</span>
                <span class="door-meta">{{ $start->translatedFormat('j F, H:i') }} · {{ $event->venue->name }}</span>
            </div>

            <div class="door-count">
                <span class="ticket-field-label">{{ __('Inside') }}</span>
                <span class="serial" data-count aria-live="polite">{{ $counts['in'] }} / {{ $counts['total'] }}</span>
            </div>
        </x-slot:stub>

        <div class="door" data-door data-url="{{ route('organizer.events.check-in.store', $event) }}"
             data-camera-error="{{ __('The camera could not start. Type the code instead.') }}"
             data-session-error="{{ __('You have been signed out. Reload the page and sign in again.') }}"
             data-busy-error="{{ __('Too many tries. Wait a minute, then go on.') }}"
             data-server-error="{{ __('The server could not check this ticket. Try again.') }}"
             data-network-error="{{ __('No connection. Try again.') }}">

            {{-- Camera: shown only when the browser has one and the page runs JavaScript. --}}
            <div class="door-camera" data-camera hidden>
                <video data-video muted playsinline aria-label="{{ __('Camera view') }}"></video>
                <button type="button" class="btn btn-outline-dark w-100" data-camera-toggle
                        data-start="{{ __('Scan with the camera') }}" data-stop="{{ __('Stop the camera') }}">{{ __('Scan with the camera') }}</button>
                <p class="door-camera-note">{{ __('Your browser will ask for the camera. It only reads the QR code; no picture is saved or sent.') }}</p>
            </div>

            <form method="POST" action="{{ route('organizer.events.check-in.store', $event) }}" class="door-form" data-form novalidate>
                @csrf
                <label for="code" class="form-label">{{ __('Ticket code') }}</label>
                <div class="door-input">
                    <input id="code" name="code" type="text" class="form-control @error('code') is-invalid @enderror"
                           placeholder="CRW-XXXX-XXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" enterkeyhint="go"
                           required maxlength="40" @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                    <button type="submit" class="btn btn-primary">{{ __('Check') }}</button>
                </div>
                @error('code') <div id="code-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </form>

            {{-- The verdict. Filled with the last result; JavaScript replaces it after each scan. --}}
            <div class="door-result" data-result role="status" aria-live="assertive"
                 @if ($last) data-state="{{ $last['result'] }}" @else hidden @endif>
                <svg class="door-icon door-icon--ok" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                <svg class="door-icon door-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6.5 6.5l11 11M17.5 6.5l-11 11"/></svg>
                <div>
                    <p class="door-verdict" data-message>{{ $last['message'] ?? '' }}</p>
                    <p class="door-detail" data-detail>
                        @if ($last && $last['type']) {{ $last['type'] }} · {{ $last['holder'] }} · @endif{{ $last['code'] ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </x-ticket>

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these events, venues and prices are invented for the demo.') }}</p>
    @endif

    @vite('resources/js/check-in.js')
</x-layouts.app>
