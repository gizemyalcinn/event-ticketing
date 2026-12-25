<x-layouts.app :title="__('Create account')">
    <x-ticket :title="__('Create account')" form-no="0002">
        <x-slot:stub>
            <p class="stub-lead">{{ __('One account for buying tickets and, if you like, organizing your own events.') }}</p>

            <p class="stub-switch mb-0">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}">{{ __('Sign in') }}</a>
            </p>
        </x-slot:stub>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <fieldset class="mb-4">
                <legend class="form-label">{{ __('I want to') }}</legend>
                <div class="account-type">
                    @foreach ([
                        'attendee' => [__('Buy tickets'), __('Find events and keep your tickets in one place.')],
                        'organizer' => [__('Organize events'), __('Publish events and sell tickets. You can buy tickets too.')],
                    ] as $value => [$heading, $hint])
                        <div>
                            <input type="radio" class="btn-check @error('account_type') is-invalid @enderror"
                                   name="account_type" id="account_type_{{ $value }}" value="{{ $value }}"
                                   @checked(old('account_type', 'attendee') === $value) required>
                            <label for="account_type_{{ $value }}">
                                <span class="tile-check" aria-hidden="true">
                                    <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 6.5l2.25 2.25L9.5 3.75"/></svg>
                                </span>
                                <strong>{{ $heading }}</strong>
                                <span>{{ $hint }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('account_type')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </fieldset>

            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Full name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       autocomplete="name" required maxlength="255"
                       @error('name') aria-describedby="name-error" aria-invalid="true" @enderror>
                @error('name')
                    <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       autocomplete="email" required maxlength="255"
                       @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           autocomplete="new-password" required minlength="10"
                           aria-describedby="password-help @error('password') password-error @enderror"
                           @error('password') aria-invalid="true" @enderror>
                    <div id="password-help" class="form-text">{{ __('At least 10 characters, with letters and numbers.') }}</div>
                    @error('password')
                        <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label">{{ __('Repeat password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-control" autocomplete="new-password" required>
                </div>
            </div>

            @foreach (['terms' => null, 'adult' => __('I am 18 or older.')] as $box => $text)
                <div class="form-check mb-2">
                    <input class="form-check-input @error($box) is-invalid @enderror" type="checkbox" name="{{ $box }}" id="{{ $box }}" value="1"
                           required @checked(old($box)) @error($box) aria-describedby="{{ $box }}-error" aria-invalid="true" @enderror>
                    <label class="form-check-label" for="{{ $box }}">
                        @if ($box === 'terms')
                            {!! __('I accept the :link.', ['link' => '<a href="'.e(route('legal.terms')).'" target="_blank">'.e(__('terms of use')).'</a>']) !!}
                        @else
                            {{ $text }}
                        @endif
                    </label>
                </div>
                @error($box)
                    <div id="{{ $box }}-error" class="invalid-feedback d-block mt-0 mb-2">{{ $message }}</div>
                @enderror
            @endforeach

            {{-- Information, not a consent to tick: we only use the data to run the account. --}}
            <p class="form-text mb-4">{!! __('How we use your details is in the :link.', ['link' => '<a href="'.e(route('legal.privacy')).'" target="_blank">'.e(__('privacy notice')).'</a>']) !!}</p>

            <button type="submit" class="btn btn-primary w-100">{{ __('Create account') }}</button>
        </form>
    </x-ticket>
</x-layouts.app>
