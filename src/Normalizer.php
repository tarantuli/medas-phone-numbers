<?php

declare(strict_types=1);

namespace Medas\PhoneNumbers;

use Medas\Core\Attributes\Service;

#[Service]
readonly class Normalizer
{
    /**
     * Normalizes a phone number. It returns a string of digits, globally unique
     *
     * @param  string  $value        The phone number value
     * @param  string  $implicitIac  The international access code to use when it appears to be a national
     *                                number, defaults to 31 (The Netherlands)
     */
    public function normalize(string $value, string $implicitIac = '31'): string|null
    {
        if ($value === '') {
            return null;
        }

        // Strip zeroes between parentheses
        $value = str_replace('(0)', '', $value);

        // Keep only 'plus' signs and digits
        $value = preg_replace('|[^\d+]|', '', $value);

        if (!$value) {
            throw new \InvalidArgumentException($value . ' is not a valid phone number');
        }

        // If the first two characters are zeroes, consider this number an international number
        if (str_starts_with($value, '00')) {
            $value = substr($value, 2);
        }

        // If the first character is a zero or a one, consider this number a national number
        if (str_starts_with($value, '0')) {
            $value = $implicitIac . substr($value, 1);
        }
        elseif (str_starts_with($value, '1')) {
            $value = $implicitIac . $value;
        }

        // Strip 'plus' signs
        return str_replace('+', '', $value);
    }
}
