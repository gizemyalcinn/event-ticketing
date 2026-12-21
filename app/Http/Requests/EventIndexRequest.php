<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventIndexRequest extends FormRequest
{
    /** Date presets offered in the filter bar. */
    public const WHEN = ['today', 'weekend', 'week', 'month'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Every filter is optional; bad values are rejected instead of silently ignored.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'city' => ['nullable', 'string', 'max:100'],
            'when' => ['nullable', Rule::in(self::WHEN)],
        ];
    }
}
