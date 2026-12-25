<?php

namespace App\Http\Requests\Auth;

use App\Enums\RoleName;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /** Long enough and with a number, yet the first ones anyone would try. */
    private const COMMON_PASSWORDS = [
        'password12', 'password123', 'password1234', 'passw0rd123', 'qwerty1234', 'qwerty12345', 'qwerty123456',
        '1q2w3e4r5t', '123456789a', 'a123456789', 'abc1234567', 'abcd123456', 'abcde12345', 'admin12345',
        'admin123456', 'welcome123', 'iloveyou123', 'sifre12345', 'sifre123456', 'parola1234', 'parola12345',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->numbers(), $this->notCommon(...)],
            // Only these two can be chosen; admin is never given from a form.
            'account_type' => ['required', Rule::in([RoleName::Attendee->value, RoleName::Organizer->value])],
            'terms' => ['accepted'],
            'adult' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'terms.accepted' => __('Accept the terms of use to open an account.'),
            'adult.accepted' => __('You must be 18 or older to open an account.'),
        ];
    }

    private function notCommon(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && in_array(mb_strtolower($value), self::COMMON_PASSWORDS, true)) {
            $fail(__('This password is too easy to guess. Choose another one.'));
        }
    }

    /**
     * Lower-case the email before validation so "Ayse@x.com" and "ayse@x.com" are the same account.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => mb_strtolower(trim($this->email))]);
        }
    }
}
