<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    /**
     * Validate that a phone number contains 10 to 15 digits (optional leading + and spaces/hyphens).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $raw = trim((string) $value);

        if (!preg_match('/^\+?[0-9\s\-]+$/', $raw)) {
            $fail('The :attribute must contain only digits (with an optional leading +) and be between 10 and 15 digits.');
            return;
        }

        $digits = preg_replace('/\D/', '', $raw);
        $length = strlen($digits);

        if ($length < 10 || $length > 15) {
            $fail('The :attribute must be between 10 and 15 digits.');
        }
    }
}
