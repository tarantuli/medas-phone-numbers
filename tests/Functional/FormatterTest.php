<?php

declare(strict_types=1);

namespace Medas\PhoneNumbersTest\Functional;

use Medas\PhoneNumbers\Formatter;
use PHPUnit\Framework\TestCase;

class FormatterTest extends TestCase
{
    public function testBasicExamples(): void
    {
        $formatter = service(Formatter::class);

        self::assertEquals('(010) 123 45 67', $formatter->formatForTheNetherlands('31101234567'));

        self::assertEquals(
            '+31 (0) 10 123 45 67',
            $formatter->formatInternationally('31101234567')
        );

        self::assertEquals(
            '+44 123 456 78 90',
            $formatter->formatForTheNetherlands('441234567890')
        );

        self::assertNull($formatter->formatForTheNetherlands(null));
    }
}
