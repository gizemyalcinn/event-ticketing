{{--
    Page shell. wide: a full-width working page aligned to the top (lists), instead of one centred ticket.
    description: this page's summary for search results and link previews (default: the site's).
    robots: "noindex" keeps a page out of search results (private and error pages).
--}}
@props(['title' => null, 'wide' => false, 'description' => null, 'robots' => null])

@php
    $pageTitle = ($title ? $title.' · ' : '').config('app.name');
    $pageDescription = Str::limit(trim(preg_replace('/\s+/', ' ', $description ?? __('Find concerts, plays, festivals and workshops, buy tickets in a few steps and show them at the door with a QR code.'))), 160);
    // Signed-in pages are personal: keep them out of search results.
    $pageRobots = $robots ?? (auth()->check() && ! request()->routeIs('home', 'events.*') ? 'noindex' : null);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092731">
    <meta name="color-scheme" content="dark">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($pageRobots)
        <meta name="robots" content="{{ $pageRobots }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Link previews (WhatsApp, Slack, LinkedIn, X). --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ __(':app: event tickets with a QR code at the door', ['app' => config('app.name')]) }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'tr' ? 'tr_TR' : 'en_US' }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    {{-- Start the main font download with the page, so text is not drawn in a fallback font first. --}}
    <link rel="preload" as="font" type="font/woff2" crossorigin
          href="{{ Vite::asset('node_modules/@fontsource-variable/archivo/files/archivo-latin-standard-normal.woff2') }}">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body data-busy-slow="{{ __('This is taking longer than usual. The server may be waking up; please wait a moment.') }}"
      data-busy-failed="{{ __('No answer from the server. Check your connection and try again.') }}">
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
                    <a href="{{ route('account.show') }}" class="header-link" title="{{ auth()->user()->name }}" @if (request()->routeIs('account.*')) aria-current="page" @endif>{{ __('My account') }}</a>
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

    <footer class="site-footer">
        <div class="container footer-bar">
            <span>{{ config('app.name') }} · {{ __('A portfolio project: no real tickets or payments.') }}</span>
            <nav aria-label="{{ __('Site') }}">
                <a href="{{ route('legal.privacy') }}" @if (request()->routeIs('legal.privacy')) aria-current="page" @endif>{{ __('Privacy') }}</a>
                <a href="{{ route('legal.terms') }}" @if (request()->routeIs('legal.terms')) aria-current="page" @endif>{{ __('Terms of use') }}</a>
                <a href="{{ route('legal.privacy') }}#cookies">{{ __('Cookies') }}</a>
                <a href="{{ config('app.repo_url') }}">{{ __('Contact on GitHub') }}</a>
            </nav>
        </div>
    </footer>
</body>
</html>
