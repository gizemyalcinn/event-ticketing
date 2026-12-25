@php
    use App\Enums\EventStatus;
    use App\Http\Controllers\EventController;
    use App\Http\Requests\Organizer\TicketTypeRequest;
    use App\Support\Money;

    $tz = EventController::DISPLAY_TZ;
    $creating = ! $event->exists;
    $local = fn ($time) => $time?->timezone($tz)->format('Y-m-d\TH:i');
    $chosen = collect(old('categories', $creating ? [] : $event->categories->pluck('id')->all()))->map(fn ($id) => (int) $id);
    $title = $creating ? __('New event') : __('Edit event');
@endphp

<x-layouts.app :title="$creating ? $title : $event->title">
    <a href="{{ route('organizer.events.index') }}" class="back-link">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2.5 4.5 7 9 11.5"/></svg>
        {{ __('My events') }}
    </a>

    <x-ticket class="ticket-shadow--manage" :title="$title" :form-no="$creating ? '—' : 'E-'.str_pad($event->id, 4, '0', STR_PAD_LEFT)" :date="$event->created_at">
        <x-slot:stub>
            @if ($creating)
                <p class="stub-lead">{{ __('The event is saved as a draft. Nobody sees it until you add ticket types and publish it.') }}</p>
            @else
                <div class="manage-state">
                    <span class="ticket-field-label">{{ __('Status') }}</span>
                    <span class="stub-value">{{ __($event->status->name) }}</span>
                    <p class="manage-hint">
                        @switch ($event->status)
                            @case (EventStatus::Draft) {{ __('Only you can see it. Publish it to start selling.') }} @break
                            @case (EventStatus::Published) {{ __('Visible to everyone and on sale.') }} @break
                            @default {{ __('Sales are closed. Paid tickets stay with their buyers.') }}
                        @endswitch
                    </p>
                </div>

                <div class="manage-actions">
                    @if ($event->status === EventStatus::Draft)
                        <form method="POST" action="{{ route('organizer.events.publish', $event) }}">
                            @csrf
                            <button type="submit" class="btn btn-stub">{{ __('Publish') }}</button>
                        </form>
                    @elseif ($event->status === EventStatus::Published)
                        {{-- Once someone holds a ticket the event cannot go back to draft (EventLifecycle::unpublish). --}}
                        @if ((int) $event->ticketTypes->sum('sold') === 0)
                            <form method="POST" action="{{ route('organizer.events.unpublish', $event) }}">
                                @csrf
                                <button type="submit" class="btn btn-stub">{{ __('Back to draft') }}</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('organizer.events.cancel', $event) }}"
                              data-confirm="{{ __('Cancel this event? Sales close and unpaid orders are cancelled. This cannot be undone.') }}">
                            @csrf
                            <button type="submit" class="btn btn-stub btn-stub--quiet">{{ __('Cancel event') }}</button>
                        </form>
                    @endif

                    @if ($event->status === EventStatus::Published)
                        <a href="{{ route('organizer.events.check-in', $event) }}" class="stub-link">{{ __('Check-in at the door') }}</a>
                    @endif
                    <a href="{{ route('events.show', $event) }}" class="stub-link">{{ __('View event page') }}</a>
                </div>
            @endif
        </x-slot:stub>

        @error('event')
            <p class="order-error manage-error" role="alert">{{ $message }}</p>
        @enderror

        <form method="POST" action="{{ $creating ? route('organizer.events.store') : route('organizer.events.update', $event) }}" novalidate>
            @csrf
            @unless ($creating) @method('PUT') @endunless

            <div class="mb-3">
                <label for="title" class="form-label">{{ __('Event name') }}</label>
                <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" maxlength="150" required
                       class="form-control @error('title') is-invalid @enderror"
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title') <div id="title-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">{{ __('Description') }}</label>
                <textarea id="description" name="description" rows="5" maxlength="5000"
                          class="form-control @error('description') is-invalid @enderror"
                          @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $event->description) }}</textarea>
                @error('description') <div id="description-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="venue_id" class="form-label">{{ __('Venue') }}</label>
                <select id="venue_id" name="venue_id" required class="form-select @error('venue_id') is-invalid @enderror"
                        @error('venue_id') aria-invalid="true" aria-describedby="venue-error" @enderror>
                    <option value="" disabled @selected(! old('venue_id', $event->venue_id))>{{ __('Choose a venue') }}</option>
                    @foreach ($venues->groupBy('city') as $city => $cityVenues)
                        <optgroup label="{{ $city }}">
                            @foreach ($cityVenues as $venue)
                                <option value="{{ $venue->id }}" @selected((int) old('venue_id', $event->venue_id) === $venue->id)>{{ $venue->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('venue_id') <div id="venue-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="starts_at" class="form-label">{{ __('Starts') }}</label>
                    <input id="starts_at" name="starts_at" type="datetime-local" required value="{{ old('starts_at', $local($event->starts_at)) }}"
                           class="form-control @error('starts_at') is-invalid @enderror"
                           @error('starts_at') aria-invalid="true" aria-describedby="starts-error" @enderror>
                    @error('starts_at') <div id="starts-error" class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6">
                    <label for="ends_at" class="form-label">{{ __('Ends') }}</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $local($event->ends_at)) }}"
                           class="form-control @error('ends_at') is-invalid @enderror"
                           aria-describedby="ends-help @error('ends_at') ends-error @enderror" @error('ends_at') aria-invalid="true" @enderror>
                    <div id="ends-help" class="form-text">{{ __('Optional. Times are Turkish time.') }}</div>
                    @error('ends_at') <div id="ends-error" class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <fieldset class="mb-4">
                <legend class="form-label">{{ __('Categories') }} <span class="legend-note">{{ __('up to 3') }}</span></legend>
                <div class="category-picks">
                    @foreach ($categories as $category)
                        <input type="checkbox" class="btn-check" name="categories[]" id="category-{{ $category->id }}"
                               value="{{ $category->id }}" @checked($chosen->contains($category->id))>
                        <label for="category-{{ $category->id }}">{{ __($category->name) }}</label>
                    @endforeach
                </div>
                @error('categories') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </fieldset>

            <button type="submit" class="btn btn-primary w-100">{{ $creating ? __('Save draft') : __('Save changes') }}</button>
        </form>

        @unless ($creating)
            <section class="ticket-types manage-types" aria-labelledby="types-heading">
                <h2 id="types-heading">{{ __('Ticket types') }}</h2>
                @if ($event->ticketTypes->isEmpty())
                    <p class="types-note">{{ __('Add at least one ticket type before publishing.') }}</p>
                @endif

                @foreach ($event->ticketTypes as $type)
                    @php
                        $bag = $errors->getBag(TicketTypeRequest::bagFor($type));
                        $sold = (int) $type->sold;
                        $value = fn (string $field, $current) => $bag->any() ? old($field, $current) : $current;
                    @endphp
                    <form method="POST" action="{{ route('organizer.events.ticket-types.update', [$event, $type]) }}" class="type-edit" novalidate
                          aria-label="{{ $type->name }}">
                        @csrf
                        @method('PUT')
                        @include('organizer.events.type-fields', ['key' => 't'.$type->id, 'bag' => $bag, 'name' => $value('name', $type->name), 'price' => $value('price', Money::input($type->price)), 'quantity' => $value('quantity', $type->quantity)])

                        <p class="type-sold">
                            <span class="ticket-field-label">{{ __('Sold') }}</span>
                            <span>{{ $sold }}</span>
                        </p>

                        <div class="type-buttons">
                            <button type="submit" class="btn btn-outline-dark btn-sm">{{ __('Save') }}</button>
                            @if ($sold === 0 && ! $type->orderItems()->exists())
                                <button type="submit" form="delete-type-{{ $type->id }}" class="btn btn-link order-cancel">{{ __('Delete') }}</button>
                            @endif
                        </div>
                    </form>
                    <form method="POST" action="{{ route('organizer.events.ticket-types.destroy', [$event, $type]) }}" id="delete-type-{{ $type->id }}" hidden
                          data-confirm="{{ __('Delete the ticket type :name?', ['name' => $type->name]) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach

                @php $newBag = $errors->getBag('newType'); @endphp
                <form method="POST" action="{{ route('organizer.events.ticket-types.store', $event) }}" class="type-edit type-new" novalidate
                      aria-label="{{ __('New ticket type') }}">
                    @csrf
                    @include('organizer.events.type-fields', ['key' => 'new', 'bag' => $newBag, 'name' => $newBag->any() ? old('name') : '', 'price' => $newBag->any() ? old('price') : '', 'quantity' => $newBag->any() ? old('quantity') : ''])

                    <div class="type-buttons">
                        <button type="submit" class="btn btn-outline-dark btn-sm">{{ __('Add') }}</button>
                    </div>
                </form>
            </section>

            @if ($event->status === EventStatus::Draft)
                <form method="POST" action="{{ route('organizer.events.destroy', $event) }}" class="manage-delete"
                      data-confirm="{{ __('Delete this draft? This cannot be undone.') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link order-cancel">{{ __('Delete draft') }}</button>
                </form>
            @endif
        @endunless
    </x-ticket>
</x-layouts.app>
