<?php

namespace App\Http\Requests;

use App\Services\OrderService;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the route already requires login; stock and event checks live in OrderService
    }

    /**
     * quantities[ticket_type_id] = how many of that type (0 to 10).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:0', 'max:'.OrderService::MAX_PER_TYPE],
        ];
    }
}
