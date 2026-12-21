{{--
    A ticket: navy stub on the left (on top on phones), perforation, paper body.
    Props: title (the stub heading), formNo (this screen's form number on the stub),
    date (the date printed on the stub; default today, e.g. an order passes its own date).
    Extra attributes (e.g. a class) go on the outer wrapper.
    Slots: $stub (stub content above the stamp), default slot (the body).
--}}
@props(['title', 'formNo', 'date' => null])

<div {{ $attributes->merge(['class' => 'ticket-shadow']) }}>
    <div class="ticket">
        <section class="ticket-stub" aria-labelledby="ticket-title">
            <h1 id="ticket-title">{{ $title }}</h1>

            {{ $stub }}

            <div class="stub-serial">
                <div>
                    <span class="ticket-field-label">{{ __('Form no.') }}</span>
                    <span class="serial">{{ $formNo }}</span>
                </div>
                <div class="text-end">
                    <span class="ticket-field-label">{{ __('Date') }}</span>
                    <span class="serial">{{ ($date ?? now())->timezone('Europe/Istanbul')->format('d.m.Y') }}</span>
                </div>
            </div>
        </section>

        <div class="ticket-body">
            {{ $slot }}
        </div>
    </div>
</div>
