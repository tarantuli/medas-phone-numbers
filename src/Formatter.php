<?php

declare(strict_types=1);

namespace Medas\PhoneNumbers;

use Medas\Core\Attributes\Service;

#[Service]
readonly class Formatter
{
    public function __construct(
        private Partitioner $partitioner,
    )
    {
    }

    /**
     * Formats a normalized number for international usage
     */
    public function formatInternationally(string|null $number): string|null
    {
        if ($number === null) {
            return null;
        }

        [$countryCode, $areaCode, $number] = $this->partitioner->partition($number);

        if ($countryCode == '31') {
            return '+31 (0) ' . $areaCode . ' ' . $this->addSpaces($number);
        }
        else {
            return '+' . $countryCode . ' (0) ' . $this->addSpaces($number);
        }
    }

    /**
     * Formats a normalized number for usage in the Netherlands
     */
    public function formatForTheNetherlands(string|null $number): string|null
    {
        if ($number === null) {
            return null;
        }

        [$countryCode, $areaCode, $number] = $this->partitioner->partition($number);

        if ($countryCode == '31') {
            return '(0' . $areaCode . ') ' . $this->addSpaces($number);
        }
        else {
            return '+' . $countryCode . ' ' . $this->addSpaces($number);
        }
    }

    /**
     * Adds spaces to a segment of a phone number for display purposes
     */
    public function addSpaces(string $number): string
    {
        if (preg_match('/^(.*?)((.)\3{2,})(.*?)$/', $number, $parts) && (strlen($parts[1]) || strlen($parts[4]))) {
            $prefix = strlen($parts[1]) >= 2 ? $this->addSpaces($parts[1]) . ' ' : $parts[1];
            $midPart = $parts[2];
            $postfix = strlen($parts[4]) >= 2 ? ' ' . $this->addSpaces($parts[4]) : $parts[4];

            return $prefix . $midPart . $postfix;
        }

        switch (strlen($number) % 3) {
            case 0:
                return implode(' ', str_split($number, 3));

            case 1:
                return implode(' ', str_split(substr($number, 0, -4), 3))
                    . ' '
                    . implode(' ', str_split(substr($number, -4), 2));

            case 2:
                return implode(' ', str_split(substr($number, 0, -2), 3)) . ' ' . substr($number, -2);
        }

        throw new \InvalidArgumentException($number . ' is not a valid  number to add spaces to');
    }
}
