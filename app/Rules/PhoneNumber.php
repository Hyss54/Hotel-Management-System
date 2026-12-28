<?php

namespace App\Rules;

use App\Support\PhoneHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    public function __construct(protected ?string $countryIso = null)
    {
    }

    /**
     * Validate that a phone number conforms to the selected country's rules
     * (or E.164 / 10-15 digits when no specific country rule matches).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = PhoneHelper::validate((string) $value, $this->countryIso);

        if (!$result['valid']) {
            $fail($result['error'] ?? 'The :attribute is not a valid phone number.');
        }
    }
}
