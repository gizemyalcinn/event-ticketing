@php $shared = config('app.demo_mode') && $user->isDemo(); @endphp

<x-layouts.app :title="__('My account')">
    <x-ticket :title="__('My account')" :form-no="'U-'.str_pad($user->id, 4, '0', STR_PAD_LEFT)" :date="$user->created_at">
        <x-slot:stub>
            <p class="stub-lead">{{ __('The details your tickets and orders are kept under.') }}</p>
            <p class="stub-switch mb-0"><a href="{{ route('legal.privacy') }}">{{ __('What this demo stores about you, and why.') }}</a></p>
        </x-slot:stub>

        <dl class="order-lines">
            <div class="order-line"><dt>{{ __('Full name') }}</dt><dd>{{ $user->name }}</dd></div>
            <div class="order-line"><dt>{{ __('Email') }}</dt><dd class="account-email">{{ $user->email }}</dd></div>
            <div class="order-line"><dt>{{ __('Member since') }}</dt><dd>{{ $user->created_at->timezone('Europe/Istanbul')->translatedFormat('j F Y') }}</dd></div>
        </dl>

        <section aria-labelledby="delete-heading">
            <h2 class="order-heading" id="delete-heading">{{ __('Delete account') }}</h2>

            @if ($shared)
                <p class="order-state mb-0">{{ __('This is a shared demo account, so it cannot be deleted.') }}</p>
            @else
                <p class="order-state">{{ __('Your name and email are erased, unpaid orders are cancelled and you can no longer open your tickets. Past sales stay in the totals without your name.') }}</p>

                @error('account')
                    <p class="order-error mb-3" role="alert">{{ $message }}</p>
                @enderror

                <form method="POST" action="{{ route('account.destroy') }}" novalidate
                      data-confirm="{{ __('Delete your account? You lose access to your tickets. This cannot be undone.') }}">
                    @csrf
                    @method('DELETE')
                    <label for="password" class="form-label">{{ __('Your password, to confirm') }}</label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           autocomplete="current-password" required
                           @error('password') aria-describedby="password-error" aria-invalid="true" @enderror>
                    @error('password')
                        <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-outline-dark w-100 mt-3">{{ __('Delete my account') }}</button>
                </form>
            @endif
        </section>
    </x-ticket>
</x-layouts.app>
