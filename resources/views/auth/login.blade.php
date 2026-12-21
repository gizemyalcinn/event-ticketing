<x-layouts.app :title="__('Sign in')">
    <x-ticket :title="__('Sign in')" form-no="0001">
        <x-slot:stub>
            <p class="stub-lead">{{ __('Sign in to buy tickets and see your orders.') }}</p>

            <p class="stub-switch mb-0">
                {{ __('No account yet?') }}
                <a href="{{ route('register') }}">{{ __('Create one') }}</a>
            </p>

            @if (config('app.demo_mode'))
                <div class="demo-logins">
                    <span class="ticket-field-label" id="demo-label">{{ __('Demo accounts') }}</span>
                    <div class="d-grid gap-2" role="group" aria-labelledby="demo-label">
                        @foreach ([
                            'attendee' => __('Attendee'),
                            'organizer' => __('Organizer'),
                            'admin' => __('Admin'),
                        ] as $role => $label)
                            <form method="POST" action="{{ route('demo.login', $role) }}">
                                @csrf
                                <button type="submit" class="btn btn-demo">
                                    {{ $label }} <small>{{ __('Sign in') }}</small>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif
        </x-slot:stub>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       autocomplete="email" required autofocus
                       @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       autocomplete="current-password" required
                       @error('password') aria-describedby="password-error" aria-invalid="true" @enderror>
                @error('password')
                    <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                <label class="form-check-label" for="remember">{{ __('Keep me signed in') }}</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">{{ __('Sign in') }}</button>
        </form>
    </x-ticket>
</x-layouts.app>
