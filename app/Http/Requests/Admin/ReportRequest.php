<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\EventController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/** The report's date range: two days (Y-m-d), by default the last 30 days up to today. */
class ReportRequest extends FormRequest
{
    public const MAX_DAYS = 366;

    public function authorize(): bool
    {
        return true; // the route is behind role:admin
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            if ($validator->errors()->isEmpty() && $this->fromDay()->diffInDays($this->toDay()) >= self::MAX_DAYS) {
                $validator->errors()->add('to', __('Choose a range of at most a year.'));
            }
        }];
    }

    public function fromDay(): Carbon
    {
        return $this->day('from') ?? $this->toDay()->subDays(29);
    }

    public function toDay(): Carbon
    {
        return $this->day('to') ?? now(EventController::DISPLAY_TZ)->startOfDay();
    }

    private function day(string $field): ?Carbon
    {
        return $this->filled($field)
            ? Carbon::createFromFormat('Y-m-d', $this->input($field), EventController::DISPLAY_TZ)->startOfDay()
            : null;
    }
}
