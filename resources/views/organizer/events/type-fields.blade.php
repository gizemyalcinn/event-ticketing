{{-- The three inputs of a ticket type row. $key keeps ids unique per row; $bag holds this row's errors. --}}
@foreach ([
    'name' => [__('Name'), 'text', ['maxlength' => 50]],
    'price' => [__('Price (₺)'), 'text', ['inputmode' => 'decimal']],
    'quantity' => [__('Quantity'), 'number', ['min' => 1, 'step' => 1]],
] as $field => [$label, $type, $attrs])
    <div class="type-field type-field--{{ $field }}">
        <label for="{{ $key }}-{{ $field }}" class="ticket-field-label">{{ $label }}</label>
        <input id="{{ $key }}-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ ${$field} }}" required
               class="form-control form-control-sm @if ($bag->has($field)) is-invalid @endif"
               @foreach ($attrs as $attr => $attrValue) {{ $attr }}="{{ $attrValue }}" @endforeach
               @if ($bag->has($field)) aria-invalid="true" aria-describedby="{{ $key }}-{{ $field }}-error" @endif>
        @if ($bag->has($field))
            <div id="{{ $key }}-{{ $field }}-error" class="invalid-feedback">{{ $bag->first($field) }}</div>
        @endif
    </div>
@endforeach
