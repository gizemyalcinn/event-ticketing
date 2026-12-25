@php
    use App\Enums\RoleName;
    use App\Services\RoleManager;

    $roleLabels = ['organizer' => __('Organizer'), 'admin' => __('Admin')];
@endphp

<x-layouts.app :title="__('Users')" wide>
    <div class="list-head">
        <h1>{{ __('Users') }}</h1>
        <p class="list-count">{{ trans_choice(':count person|:count people', $users->total(), ['count' => $users->total()]) }}</p>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar" role="search" aria-label="{{ __('Find users') }}">
        <div class="filter-fields filter-fields--users">
            <div class="filter-search">
                <label for="q" class="visually-hidden">{{ __('Name or email') }}</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control"
                       placeholder="{{ __('Name or email') }}" maxlength="100">
            </div>
            <div>
                <label for="role" class="visually-hidden">{{ __('Role') }}</label>
                <select id="role" name="role" class="form-select">
                    <option value="">{{ __('All roles') }}</option>
                    @foreach (RoleName::cases() as $role)
                        <option value="{{ $role->value }}" @selected(($filters['role'] ?? null) === $role->value)>{{ __($role->name) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
        </div>
    </form>

    @error('roles')
        <p class="flash flash--error" role="alert">{{ $message }}</p>
    @enderror

    @if ($users->isEmpty())
        <div class="empty-state">
            <h2>{{ __('Nobody matches this search.') }}</h2>
            <p>{{ __('Try part of a name or an email address.') }}</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light">{{ __('Show everyone') }}</a>
        </div>
    @else
        {{-- A flat ticket: the stub carries the page's place in the list, the paper body the people. --}}
        <section class="day-ticket ledger" aria-label="{{ __('Users') }}">
            <div class="day-stub ledger-stub">
                <span class="ticket-field-label">{{ __('Showing') }}</span>
                <span class="serial">{{ $users->firstItem() }}–{{ $users->lastItem() }}</span>
            </div>
            <ul class="day-rows ledger-rows">
                @foreach ($users as $user)
                    <li class="user-row">
                        <div class="user-who">
                            <span class="user-name">{{ $user->shownName() }}@if ($user->is(auth()->user())) <span class="user-you">({{ __('you') }})</span>@endif</span>
                            <span class="user-email">{{ $user->shownEmail() }}</span>
                        </div>

                        <p class="user-figures">
                            <span><span class="ticket-field-label">{{ __('Orders') }}</span> {{ $user->orders_count }}</span>
                            <span><span class="ticket-field-label">{{ __('Events') }}</span> {{ $user->events_count }}</span>
                        </p>

                        <form method="POST" action="{{ route('admin.users.roles', $user) }}" class="user-roles"
                              aria-label="{{ __('Roles of :name', ['name' => $user->shownName()]) }}">
                            @csrf
                            @method('PUT')
                            <div class="category-picks">
                                @foreach (RoleManager::MANAGED as $role)
                                    <input type="checkbox" class="btn-check" name="roles[]" value="{{ $role->value }}"
                                           id="role-{{ $user->id }}-{{ $role->value }}" @checked($user->hasRole($role))>
                                    <label for="role-{{ $user->id }}-{{ $role->value }}">{{ $roleLabels[$role->value] }}</label>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-outline-dark btn-sm">{{ __('Save') }}</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        @if ($users->hasPages())
            <nav class="list-pages" aria-label="{{ __('Pages') }}">{{ $users->links() }}</nav>
        @endif
    @endif

    @if (config('app.demo_mode'))
        <p class="demo-note">{{ __('Demo data: these people are invented for the demo. Anyone who really signed up is shown masked.') }}</p>
    @endif
</x-layouts.app>
