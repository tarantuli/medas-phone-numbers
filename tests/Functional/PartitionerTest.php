<?php

declare(strict_types=1);

namespace Medas\PhoneNumbersTest\Functional;

use Medas\PhoneNumbers\Partitioner;
use PHPUnit\Framework\TestCase;

class PartitionerTest extends TestCase
{
    public function testBasicExamples(): void
    {
        $partitioner = service(Partitioner::class);

        self::assertEquals(['31', '10', '1234567'], $partitioner->partition('31101234567'));

        // Mobile numbers use the single-digit '6' area code
        self::assertEquals(['31', '6', '12345678'], $partitioner->partition('31612345678'));

        // Non-Dutch country codes resolve to an empty area code; the full
        // national number is returned as the customer number
        self::assertEquals(['44', '', '1234567890'], $partitioner->partition('441234567890'));
    }

    public function testFindCountryCode(): void
    {
        $partitioner = service(Partitioner::class);

        self::assertEquals(['44', '1234567890'], $partitioner->findCountryCode('441234567890'));
        self::assertEquals(['1', '2025550123'], $partitioner->findCountryCode('12025550123'));
        self::assertEquals(['', '999999999'], $partitioner->findCountryCode('999999999'));
    }

    public function testFindAreaCode(): void
    {
        $partitioner = service(Partitioner::class);

        self::assertEquals(['10', '1234567'], $partitioner->findAreaCode('31', '101234567'));
        self::assertEquals(['6', '12345678'], $partitioner->findAreaCode('31', '612345678'));

        // A country code outside the Dutch area code table always returns an empty area code
        self::assertEquals(['', '1234567890'], $partitioner->findAreaCode('44', '1234567890'));
    }
}
