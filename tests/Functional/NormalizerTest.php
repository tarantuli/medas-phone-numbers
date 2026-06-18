<?php

declare(strict_types=1);

namespace Medas\PhoneNumbersTest\Functional;

use Medas\PhoneNumbers\Normalizer;
use PHPUnit\Framework\TestCase;

class NormalizerTest extends TestCase
{
    public function testBasicExamples(): void
    {
        $normalizer = service(Normalizer::class);

        self::assertEquals('31101234567', $normalizer->normalize('010-1234567'));
        self::assertEquals('31101234567', $normalizer->normalize('+31 10 123 4567'));
        self::assertEquals('31101234567', $normalizer->normalize('0031101234567'));
        self::assertNull($normalizer->normalize(''));
    }

    public function testImplicitIac(): void
    {
        $normalizer = service(Normalizer::class);

        // Treat a leading 0/1 as Belgian rather than Dutch
        self::assertEquals('3210234567', $normalizer->normalize('010234567', implicitIac: '32'));
    }
}
