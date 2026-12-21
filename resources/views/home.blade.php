<x-layouts.app>
    <div class="page-intro py-5">
        @auth
            <h1 class="display-5 fw-bold mb-3">{{ __('Welcome, :name.', ['name' => auth()->user()->name]) }}</h1>
        @else
            <h1 class="display-5 fw-bold mb-3">{{ config('app.name') }}</h1>
        @endauth

        <p class="lead text-stub-muted mb-4">{{ __('The event list arrives in the next step.') }}</p>

        @guest
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary">{{ __('Sign in') }}</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light">{{ __('Create account') }}</a>
            </div>
        @endguest
    </div>
</x-layouts.app>
