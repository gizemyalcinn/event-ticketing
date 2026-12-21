<?php

namespace App\Http\Requests\Organizer;

use App\Models\TicketType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A ticket type. The price is typed in lira ("450" or "450,50") and stored in kuruş. */
class TicketTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the controller checks the EventPolicy
    }

    /** Errors go to the row that was sent, so the other rows on the page stay untouched. */
    public static function bagFor(?TicketType $type): string
    {
        return $type ? 'type'.$type->id : 'newType';
    }

    protected function prepareForValidation(): void
    {
        $this->errorBag = self::bagFor($this->route('ticketType'));

        // Turkish decimal comma: "450,50" -> "450.50"; drop thousands dots like "1.250".
        $price = (string) $this->input('price');
        if (str_contains($price, ',')) {
            $price = str_replace(['.', ','], ['', '.'], $price);
        }

        $this->merge(['price' => trim($price)]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $event = $this->route('event');
        $type = $this->route('ticketType');

        return [
            // A name is used once per event (two "VIP" rows would confuse buyers).
            'name' => ['required', 'string', 'max:50',
                Rule::unique('ticket_types')->where('event_id', $event->id)->ignore($type?->id)],
            'price' => ['required', 'numeric', 'min:0', 'max:100000', 'decimal:0,2'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    /**
     * "name" means a person's name everywhere else; here it is the ticket type's.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => __('validation.attributes.ticket_type_name')];
    }

    /** @return array{name: string, price: int, quantity: int} */
    public function typeAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
            'price' => (int) round($this->validated('price') * 100),
            'quantity' => (int) $this->validated('quantity'),
        ];
    }
}
