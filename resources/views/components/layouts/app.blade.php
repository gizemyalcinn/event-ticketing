{{-- Page shell. wide: a full-width working page aligned to the top (lists), instead of one centred ticket. --}}
@props(['title' => null, 'wide' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#030164">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    {{-- Start the main font download with the page, so text is not drawn in a fallback font first. --}}
    <link rel="preload" as="font" type="font/woff2" crossorigin
          href="{{ Vite::asset('node_modules/@fontsource-variable/archivo/files/archivo-latin-standard-normal.woff2') }}">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>
    <a class="visually-hidden-focusable btn btn-light position-absolute m-2" href="#main">{{ __('Skip to content') }}</a>

    <header class="site-header">
        <div class="container header-bar">
            <a class="wordmark" href="{{ route('home') }}">{{ config('app.name') }}<span class="wordmark-dot" aria-hidden="true">.</span></a>

            @auth
                {{-- On phones this row moves under the wordmark (see .header-nav). --}}
                <nav class="header-nav" aria-label="{{ __('Account') }}">
                    @if (auth()->user()->hasRole(\App\Enums\RoleName::Organizer) || auth()->user()->hasRole(\App\Enums\RoleName::Admin))
                        <a href="{{ route('organizer.events.index') }}" class="header-link" @if (request()->routeIs('organizer.*')) aria-current="page" @endif>{{ __('My events') }}</a>
                    @endif
                    @if (auth()->user()->hasRole(\App\Enums\RoleName::Admin))
                        <a href="{{ route('admin.users.index') }}" class="header-link" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>{{ __('Users') }}</a>
                        <a href="{{ route('admin.reports.index') }}" class="header-link" @if (request()->routeIs('admin.reports.*')) aria-current="page" @endif>{{ __('Report') }}</a>
                    @endif
                    <a href="{{ route('tickets.index') }}" class="header-link" @if (request()->routeIs('tickets.index')) aria-current="page" @endif>{{ __('My tickets') }}</a>
                </nav>
            @endauth

            <div class="header-tools">
                @auth
                    <span class="header-user d-none d-lg-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light text-nowrap">{{ __('Sign out') }}</button>
                    </form>
                @endauth
                @guest
                    @unless (request()->routeIs('login', 'register'))
                        <a href="{{ route('login') }}" class="header-link">{{ __('Sign in') }}</a>
                    @endunless
                @endguest

                <form method="POST" action="{{ route('locale.update') }}" class="lang-switch" aria-label="{{ __('Language') }}">
                    @csrf
                    @foreach (['tr' => 'Türkçe', 'en' => 'English'] as $code => $label)
                        <button type="submit" name="locale" value="{{ $code }}"
                                aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
                                lang="{{ $code }}" title="{{ $label }}">
                            {{ strtoupper($code) }}
                        </button>
                    @endforeach
                </form>
            </div>
        </div>
    </header>

    <main id="main" class="flex-grow-1 d-flex flex-column py-4 py-md-5">
        <div @class(['container', 'my-md-auto' => ! $wide])>
            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </div>
    </main>
</body>
</html>
