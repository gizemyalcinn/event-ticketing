{{--
    Every error page: a voided ticket. The status code is the form number on the stub,
    the body says what happened and offers the way back.
    Props: code, title, message.
--}}
@props(['code', 'title', 'message'])

<x-layouts.app :title="$title" :description="$message" :robots="'noindex'">
    <x-ticket :title="$title" :form-no="(string) $code" class="error-ticket">
        <x-slot:stub>
            <p class="stub-lead">{{ __('This ticket is void.') }}</p>
        </x-slot:stub>

        <p class="error-code" aria-hidden="true">{{ $code }}</p>
        <p class="error-message">{{ $message }}</p>

        <div class="error-actions">
            <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Back to events') }}</a>
            {{ $slot }}
        </div>
    </x-ticket>
</x-layouts.app>
