<?php

namespace App\Http\Requests\Organizer;

use App\Http\Controllers\EventController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

/**
 * Create and edit an event. Times come from <input type="datetime-local"> in Turkish time
 * ("2026-12-26T20:30") and are stored in UTC.
 */
class EventRequest extends FormRequest
{
    private const FORMAT = 'Y-m-d\TH:i';

    public function authorize(): bool
    {
        return true; // the controller checks the EventPolicy
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue_id' => ['required', 'integer', 'exists:venues,id'],
            'starts_at' => ['required', 'date_format:'.self::FORMAT],
            'ends_at' => ['nullable', 'date_format:'.self::FORMAT, 'after:starts_at'],
            'categories' => ['nullable', 'array', 'max:3'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }

    /** A new or moved start must be in the future (in Turkish time). */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->has('starts_at')) {
                return;
            }

            $event = $this->route('event');
            $start = $this->localTime('starts_at');
            $moved = ! $event || ! $event->starts_at->equalTo($start);

            if ($moved && $start->isPast()) {
                $validator->errors()->add('starts_at', __('The start must be in the future.'));
            }
        }];
    }

    /** Validated values ready for the model: UTC times, categories kept apart. */
    public function eventAttributes(): array
    {
        return [
            'title' => $this->validated('title'),
            'description' => $this->validated('description'),
            'venue_id' => $this->validated('venue_id'),
            'starts_at' => $this->localTime('starts_at')->utc(),
            'ends_at' => $this->filled('ends_at') ? $this->localTime('ends_at')->utc() : null,
        ];
    }

    private function localTime(string $field): Carbon
    {
        return Carbon::createFromFormat(self::FORMAT, $this->input($field), EventController::DISPLAY_TZ)->seconds(0);
    }
}
