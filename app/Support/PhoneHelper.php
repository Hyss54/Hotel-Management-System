<?php

namespace App\Support;

use App\Models\Customer;

class PhoneHelper
{
    public const DEFAULT_COUNTRY = 'GH';
    public const OTHER_COUNTRY = 'OTHER';

    /**
     * Supported countries for the selector and per-country phone validation.
     * Ghana is listed first as the default hotel country, followed by West African
     * neighbors and common international origins.
     *
     * @return array<string, array{iso: string, name: string, dial_code: string, national_min: int, national_max: int, strip_trunk_zero: bool, placeholder: string, national_regex?: string, hint: string}>
     */
    public static function countries(): array
    {
        return [
            'GH' => [
                'iso' => 'GH',
                'name' => 'Ghana',
                'dial_code' => '+233',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '050 429 5350',
                'national_regex' => '/^[235]\d{8}$/',
                'hint' => '10 digits starting with 0 (or 9 digits after +233)',
            ],
            'TG' => [
                'iso' => 'TG',
                'name' => 'Togo',
                'dial_code' => '+228',
                'national_min' => 8,
                'national_max' => 8,
                'strip_trunk_zero' => false,
                'placeholder' => '90 12 34 56',
                'hint' => '8 digits after +228',
            ],
            'BJ' => [
                'iso' => 'BJ',
                'name' => 'Benin',
                'dial_code' => '+229',
                'national_min' => 8,
                'national_max' => 10,
                'strip_trunk_zero' => false,
                'placeholder' => '01 97 12 34 56',
                'hint' => '8 to 10 digits after +229',
            ],
            'CI' => [
                'iso' => 'CI',
                'name' => "Côte d'Ivoire",
                'dial_code' => '+225',
                'national_min' => 10,
                'national_max' => 10,
                'strip_trunk_zero' => false,
                'placeholder' => '07 12 34 56 78',
                'hint' => '10 digits after +225',
            ],
            'BF' => [
                'iso' => 'BF',
                'name' => 'Burkina Faso',
                'dial_code' => '+226',
                'national_min' => 8,
                'national_max' => 8,
                'strip_trunk_zero' => false,
                'placeholder' => '70 12 34 56',
                'hint' => '8 digits after +226',
            ],
            'NG' => [
                'iso' => 'NG',
                'name' => 'Nigeria',
                'dial_code' => '+234',
                'national_min' => 10,
                'national_max' => 10,
                'strip_trunk_zero' => true,
                'placeholder' => '080 1234 5678',
                'hint' => '10 digits after +234 (or 11 with leading 0)',
            ],
            'SN' => [
                'iso' => 'SN',
                'name' => 'Senegal',
                'dial_code' => '+221',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => false,
                'placeholder' => '77 123 45 67',
                'hint' => '9 digits after +221',
            ],
            'LR' => [
                'iso' => 'LR',
                'name' => 'Liberia',
                'dial_code' => '+231',
                'national_min' => 7,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '077 123 4567',
                'hint' => '7 to 9 digits after +231',
            ],
            'SL' => [
                'iso' => 'SL',
                'name' => 'Sierra Leone',
                'dial_code' => '+232',
                'national_min' => 8,
                'national_max' => 8,
                'strip_trunk_zero' => true,
                'placeholder' => '076 123 456',
                'hint' => '8 digits after +232',
            ],
            'GM' => [
                'iso' => 'GM',
                'name' => 'Gambia',
                'dial_code' => '+220',
                'national_min' => 7,
                'national_max' => 7,
                'strip_trunk_zero' => false,
                'placeholder' => '301 2345',
                'hint' => '7 digits after +220',
            ],
            'GN' => [
                'iso' => 'GN',
                'name' => 'Guinea',
                'dial_code' => '+224',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => false,
                'placeholder' => '621 12 34 56',
                'hint' => '9 digits after +224',
            ],
            'ML' => [
                'iso' => 'ML',
                'name' => 'Mali',
                'dial_code' => '+223',
                'national_min' => 8,
                'national_max' => 8,
                'strip_trunk_zero' => false,
                'placeholder' => '65 12 34 56',
                'hint' => '8 digits after +223',
            ],
            'NE' => [
                'iso' => 'NE',
                'name' => 'Niger',
                'dial_code' => '+227',
                'national_min' => 8,
                'national_max' => 8,
                'strip_trunk_zero' => false,
                'placeholder' => '96 12 34 56',
                'hint' => '8 digits after +227',
            ],
            'CM' => [
                'iso' => 'CM',
                'name' => 'Cameroon',
                'dial_code' => '+237',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => false,
                'placeholder' => '671 23 45 67',
                'hint' => '9 digits after +237',
            ],
            'GB' => [
                'iso' => 'GB',
                'name' => 'United Kingdom',
                'dial_code' => '+44',
                'national_min' => 10,
                'national_max' => 10,
                'strip_trunk_zero' => true,
                'placeholder' => '07700 900123',
                'hint' => '10 digits after +44 (or 11 with leading 0)',
            ],
            'US' => [
                'iso' => 'US',
                'name' => 'United States / Canada',
                'dial_code' => '+1',
                'national_min' => 10,
                'national_max' => 10,
                'strip_trunk_zero' => false,
                'placeholder' => '202 555 0143',
                'hint' => '10 digits after +1',
            ],
            'DE' => [
                'iso' => 'DE',
                'name' => 'Germany',
                'dial_code' => '+49',
                'national_min' => 6,
                'national_max' => 12,
                'strip_trunk_zero' => true,
                'placeholder' => '0151 23456789',
                'hint' => '6 to 12 digits after +49',
            ],
            'FR' => [
                'iso' => 'FR',
                'name' => 'France',
                'dial_code' => '+33',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '06 12 34 56 78',
                'hint' => '9 digits after +33 (or 10 with leading 0)',
            ],
            'NL' => [
                'iso' => 'NL',
                'name' => 'Netherlands',
                'dial_code' => '+31',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '06 12345678',
                'hint' => '9 digits after +31',
            ],
            'IT' => [
                'iso' => 'IT',
                'name' => 'Italy',
                'dial_code' => '+39',
                'national_min' => 6,
                'national_max' => 11,
                'strip_trunk_zero' => false,
                'placeholder' => '312 345 6789',
                'hint' => '6 to 11 digits after +39',
            ],
            'ES' => [
                'iso' => 'ES',
                'name' => 'Spain',
                'dial_code' => '+34',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => false,
                'placeholder' => '612 345 678',
                'hint' => '9 digits after +34',
            ],
            'BE' => [
                'iso' => 'BE',
                'name' => 'Belgium',
                'dial_code' => '+32',
                'national_min' => 8,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '0470 12 34 56',
                'hint' => '8 to 9 digits after +32',
            ],
            'CH' => [
                'iso' => 'CH',
                'name' => 'Switzerland',
                'dial_code' => '+41',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '079 123 45 67',
                'hint' => '9 digits after +41',
            ],
            'ZA' => [
                'iso' => 'ZA',
                'name' => 'South Africa',
                'dial_code' => '+27',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '082 123 4567',
                'hint' => '9 digits after +27',
            ],
            'KE' => [
                'iso' => 'KE',
                'name' => 'Kenya',
                'dial_code' => '+254',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '0712 345678',
                'hint' => '9 digits after +254',
            ],
            'EG' => [
                'iso' => 'EG',
                'name' => 'Egypt',
                'dial_code' => '+20',
                'national_min' => 9,
                'national_max' => 10,
                'strip_trunk_zero' => true,
                'placeholder' => '010 1234 5678',
                'hint' => '9 to 10 digits after +20',
            ],
            'MA' => [
                'iso' => 'MA',
                'name' => 'Morocco',
                'dial_code' => '+212',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '0612 345678',
                'hint' => '9 digits after +212',
            ],
            'AE' => [
                'iso' => 'AE',
                'name' => 'UAE',
                'dial_code' => '+971',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '050 123 4567',
                'hint' => '9 digits after +971',
            ],
            'IN' => [
                'iso' => 'IN',
                'name' => 'India',
                'dial_code' => '+91',
                'national_min' => 10,
                'national_max' => 10,
                'strip_trunk_zero' => true,
                'placeholder' => '98765 43210',
                'hint' => '10 digits after +91',
            ],
            'CN' => [
                'iso' => 'CN',
                'name' => 'China',
                'dial_code' => '+86',
                'national_min' => 11,
                'national_max' => 11,
                'strip_trunk_zero' => false,
                'placeholder' => '138 0013 8000',
                'hint' => '11 digits after +86',
            ],
            'AU' => [
                'iso' => 'AU',
                'name' => 'Australia',
                'dial_code' => '+61',
                'national_min' => 9,
                'national_max' => 9,
                'strip_trunk_zero' => true,
                'placeholder' => '0412 345 678',
                'hint' => '9 digits after +61',
            ],
        ];
    }

    /**
     * Find a country configuration by ISO code.
     *
     * @return array<string, mixed>|null
     */
    public static function findCountry(?string $iso): ?array
    {
        if (!$iso) {
            return null;
        }

        $upper = strtoupper(trim($iso));
        if ($upper === self::OTHER_COUNTRY) {
            return null;
        }

        return self::countries()[$upper] ?? null;
    }

    /**
     * Find the country whose dial code matches the beginning of an international (+...) number.
     *
     * @return array<string, mixed>|null
     */
    public static function matchCountryByDialCode(string $e164Candidate): ?array
    {
        if (!str_starts_with($e164Candidate, '+')) {
            return null;
        }

        $countries = self::countries();
        uasort($countries, fn (array $a, array $b) => strlen($b['dial_code']) <=> strlen($a['dial_code']));

        foreach ($countries as $country) {
            if (str_starts_with($e164Candidate, $country['dial_code'])) {
                return $country;
            }
        }

        return null;
    }

    /**
     * Detect the best country ISO and display value for an existing stored phone number.
     *
     * @return array{country: string, local: string}
     */
    public static function detectCountryFromNumber(?string $value): array
    {
        $raw = trim((string) $value);
        if ($raw === '' || strtoupper($raw) === 'N/A') {
            return ['country' => self::DEFAULT_COUNTRY, 'local' => ''];
        }

        $compact = preg_replace('/[\s\-()]/', '', $raw);
        if (str_starts_with($compact, '00')) {
            $compact = '+' . substr($compact, 2);
        }

        if (str_starts_with($compact, '+')) {
            $matched = self::matchCountryByDialCode($compact);
            if ($matched) {
                $national = substr($compact, strlen($matched['dial_code']));
                if ($matched['strip_trunk_zero'] && !str_starts_with($national, '0') && strlen($national) === $matched['national_max']) {
                    $national = '0' . $national;
                }

                return [
                    'country' => $matched['iso'],
                    'local' => $national,
                ];
            }

            return [
                'country' => self::OTHER_COUNTRY,
                'local' => $compact,
            ];
        }

        return [
            'country' => self::DEFAULT_COUNTRY,
            'local' => $raw,
        ];
    }

    /**
     * Validate and normalize a phone number using per-country rules when available.
     *
     * @return array{valid: bool, normalized: ?string, error: ?string, country: ?array}
     */
    public static function validate(?string $value, ?string $countryIso = null): array
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return ['valid' => false, 'normalized' => null, 'error' => 'The :attribute field is required.', 'country' => null];
        }

        if (!preg_match('/^\+?[0-9\s\-()]+$/', $raw)) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => 'The :attribute must contain only digits (with an optional leading +), spaces, or hyphens.',
                'country' => null,
            ];
        }

        $compact = preg_replace('/[\s\-()]/', '', $raw);

        // Convert international exit prefix "00" to "+" (e.g., 00233... -> +233...)
        if (str_starts_with($compact, '00') && strlen($compact) > 4) {
            $compact = '+' . substr($compact, 2);
        }

        // Case 1: Full international number starting with "+"
        if (str_starts_with($compact, '+')) {
            $allDigits = substr($compact, 1);
            if (!ctype_digit($allDigits)) {
                return [
                    'valid' => false,
                    'normalized' => null,
                    'error' => 'The :attribute format is invalid.',
                    'country' => null,
                ];
            }

            $matchedCountry = self::matchCountryByDialCode($compact);
            if ($matchedCountry) {
                $dialDigits = ltrim($matchedCountry['dial_code'], '+');
                $national = substr($allDigits, strlen($dialDigits));

                if ($matchedCountry['strip_trunk_zero']) {
                    $national = preg_replace('/^0/', '', $national);
                }

                return self::validateNationalForCountry($national, $matchedCountry);
            }

            // Unknown country dial code: apply strict E.164 length (10 to 15 digits)
            $totalLen = strlen($allDigits);
            if ($totalLen < 10 || $totalLen > 15) {
                return [
                    'valid' => false,
                    'normalized' => null,
                    'error' => 'The :attribute must be between 10 and 15 digits in international format (e.g. +233504295350).',
                    'country' => null,
                ];
            }

            return [
                'valid' => true,
                'normalized' => '+' . $allDigits,
                'error' => null,
                'country' => null,
            ];
        }

        // Case 2: No leading "+" — digits only
        $digits = $compact;
        if (!ctype_digit($digits)) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => 'The :attribute must contain only digits.',
                'country' => null,
            ];
        }

        $iso = $countryIso ? strtoupper(trim($countryIso)) : null;

        // Explicit country selected (and not OTHER)
        if ($iso && $iso !== self::OTHER_COUNTRY) {
            $country = self::findCountry($iso);
            if ($country) {
                $dialDigits = ltrim($country['dial_code'], '+');
                $national = $digits;

                // If user typed the country code without "+" (e.g. 233504295350 while Ghana is selected)
                if (str_starts_with($national, $dialDigits)) {
                    $candidate = substr($national, strlen($dialDigits));
                    $candidateStripped = $country['strip_trunk_zero'] ? preg_replace('/^0/', '', $candidate) : $candidate;
                    if (strlen($candidateStripped) >= $country['national_min'] && strlen($candidateStripped) <= $country['national_max']) {
                        $national = $candidateStripped;
                    }
                } elseif ($country['strip_trunk_zero']) {
                    $national = preg_replace('/^0/', '', $national);
                }

                return self::validateNationalForCountry($national, $country);
            }
        }

        // Fallback when no country selector was submitted (legacy/API callers):
        // Recognize standard local Ghana numbers and normalize them to +233...
        $ghana = self::findCountry(self::DEFAULT_COUNTRY);
        if ($ghana) {
            if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
                $ghResult = self::validateNationalForCountry(substr($digits, 1), $ghana);
                if ($ghResult['valid']) {
                    return $ghResult;
                }
            }
            if (strlen($digits) === 12 && str_starts_with($digits, '233')) {
                $ghResult = self::validateNationalForCountry(substr($digits, 3), $ghana);
                if ($ghResult['valid']) {
                    return $ghResult;
                }
            }
        }

        // Otherwise enforce the baseline 10 to 15 digits rule
        $length = strlen($digits);
        if ($length < 10 || $length > 15) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => $iso === self::OTHER_COUNTRY
                    ? 'For "Other" country, enter a full international number with + and 10 to 15 digits.'
                    : 'The :attribute must be between 10 and 15 digits (or select the guest\'s country code).',
                'country' => null,
            ];
        }

        return [
            'valid' => true,
            'normalized' => $iso === self::OTHER_COUNTRY ? '+' . $digits : $digits,
            'error' => null,
            'country' => null,
        ];
    }

    /**
     * Validate a national significant number (without country code or optional trunk zero)
     * against a specific country's rules.
     *
     * @param array<string, mixed> $country
     * @return array{valid: bool, normalized: ?string, error: ?string, country: array<string, mixed>}
     */
    protected static function validateNationalForCountry(string $national, array $country): array
    {
        $len = strlen($national);
        $min = $country['national_min'];
        $max = $country['national_max'];

        if ($len < $min || $len > $max) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => "The :attribute is not a valid {$country['name']} ({$country['dial_code']}) number. Expected {$country['hint']}.",
                'country' => $country,
            ];
        }

        if (isset($country['national_regex']) && !preg_match($country['national_regex'], $national)) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => "The :attribute is not a valid {$country['name']} ({$country['dial_code']}) number. Example: {$country['placeholder']}.",
                'country' => $country,
            ];
        }

        $normalized = $country['dial_code'] . $national;
        $totalDigits = strlen(ltrim($normalized, '+'));
        if ($totalDigits > 15) {
            return [
                'valid' => false,
                'normalized' => null,
                'error' => 'The :attribute exceeds the maximum international length of 15 digits.',
                'country' => $country,
            ];
        }

        return [
            'valid' => true,
            'normalized' => $normalized,
            'error' => null,
            'country' => $country,
        ];
    }

    /**
     * Normalize a valid or partially entered phone number into standard E.164 format.
     * Returns null when the input is blank or "N/A".
     */
    public static function normalize(?string $value, ?string $countryIso = null): ?string
    {
        $raw = trim((string) $value);
        if ($raw === '' || strtoupper($raw) === 'N/A') {
            return null;
        }

        $result = self::validate($raw, $countryIso);
        if ($result['valid'] && $result['normalized']) {
            return $result['normalized'];
        }

        return null;
    }

    /**
     * Build equivalent database lookup strings for a normalized phone number so legacy
     * records stored without country code (e.g. 0504295350) match +233504295350.
     *
     * @return array<int, string>
     */
    public static function matchVariants(string $normalized): array
    {
        $compact = preg_replace('/[\s\-()]/', '', trim($normalized));
        if ($compact === '') {
            return [];
        }

        $variants = [$compact];

        if (str_starts_with($compact, '+')) {
            $withoutPlus = substr($compact, 1);
            $variants[] = $withoutPlus;
            $variants[] = '00' . $withoutPlus;

            $country = self::matchCountryByDialCode($compact);
            if ($country) {
                $national = substr($compact, strlen($country['dial_code']));
                if ($country['strip_trunk_zero']) {
                    $national = preg_replace('/^0/', '', $national);
                    $variants[] = '0' . $national;
                }
                $variants[] = $national;
                $dialDigits = ltrim($country['dial_code'], '+');
                $variants[] = $dialDigits . $national;
                $variants[] = '+' . $dialDigits . '0' . $national;
            }
        } else {
            $variants[] = '+' . $compact;
        }

        return array_values(array_unique(array_filter($variants)));
    }

    /**
     * Find an existing customer whose phone number matches after normalization.
     */
    public static function findDuplicateCustomer(?string $value, ?string $countryIso = null, ?int $ignoreCustomerId = null): ?Customer
    {
        $normalized = self::normalize($value, $countryIso);
        if (!$normalized) {
            return null;
        }

        $variants = self::matchVariants($normalized);
        if (empty($variants)) {
            return null;
        }

        $placeholders = implode(',', array_fill(0, count($variants), '?'));

        $query = Customer::query()
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->where('phone', '!=', 'N/A')
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '(', ''), ')', '') IN ({$placeholders})", $variants);

        if ($ignoreCustomerId) {
            $query->where('id', '!=', $ignoreCustomerId);
        }

        return $query->orderByDesc('id')->first();
    }
}
