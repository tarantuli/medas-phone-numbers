# medas-phone-numbers

Part of the [Medas framework](https://github.com/tarantuli/medas-core).

## Description

Normalizes, partitions, and formats phone numbers, with built-in lookup tables for international access codes and Dutch area codes.

`Normalizer` turns free-form user input into a canonical, internationally unique digit string. It strips parenthesized zeroes (e.g. `(0)`), keeps only digits and a leading `+`, and resolves leading `00`/`0`/`1` prefixes against an implicit international access code (defaulting to `31`, the Netherlands) so that both national and international notations collapse to the same normalized form.

`Partitioner` splits a number into country code, area code, and customer number. It first normalizes the input via `Normalizer`, then matches the international access code against a built-in prefix table (`findCountryCode()`), and for Dutch numbers further matches the national part against a Dutch area code table (`findAreaCode()`). Both lookups check prefix lengths in the order the table defines them (1, then 2, then 3 digits) and return on the first match. Unmatched country or area codes are returned as empty strings, with the remainder left intact.

`Formatter` takes a normalized number, partitions it via `Partitioner`, and renders it for display, either in Dutch domestic style (`formatForTheNetherlands()`) or international style (`formatInternationally()`). Both delegate spacing of the customer-number digits to `addSpaces()`, which groups digits in twos or threes and additionally collapses runs of 3+ repeated digits into a single unbroken block (handling local Dutch conventions, e.g. numbers with repeated tens or hundreds digits).

## Usage

### Package developer context

Inject whichever of the three services you need; each can be used independently of the others:

```php
use Medas\Core\Attributes\Service;
use Medas\PhoneNumbers\{Formatter, Normalizer, Partitioner};

#[Service]
readonly class CustomerContactService
{
    public function __construct(
        private Normalizer  $normalizer,
        private Partitioner $partitioner,
        private Formatter   $formatter,
    ) {}

    public function displayNumber(string $rawInput): string|null
    {
        // Render for Dutch domestic display, e.g. "(010) 123 4567"
        $normalized = $this->normalizer->normalize($rawInput);

        return $this->formatter->formatForTheNetherlands($normalized);
    }
}
```

**Normalizing user input:**

```php
$normalizer->normalize('010-1234567');     // '31101234567'
$normalizer->normalize('+31 10 123 4567'); // '31101234567'
$normalizer->normalize('0031101234567');   // '31101234567'
$normalizer->normalize('');                // null
```

By default, a leading `0` or `1` is treated as a Dutch national number. Pass `$implicitIac` to assume a different home country for ambiguous national-style input:

```php
// Treat a leading 0/1 as Belgian rather than Dutch
$normalizer->normalize('010234567', implicitIac: '32');
```

**Partitioning a normalized number:**

```php
[$countryCode, $areaCode, $customerNumber] = $partitioner->partition('31101234567');
// ['31', '10', '1234567']

[$countryCode, $areaCode, $customerNumber] = $partitioner->partition('31612345678');
// ['31', '6', '12345678']  (mobile numbers use the single-digit '6' area code)

[$countryCode, $remainder] = $partitioner->findCountryCode('441234567890');
// ['44', '1234567890']
```

Any country other than the Netherlands resolves to an empty area code, since `AREA_CODES` only contains Dutch entries; the full national number is returned as the customer number in that case.

**Formatting for display:**

```php
$formatter->formatForTheNetherlands('31101234567'); // '(010) 123 4567'
$formatter->formatInternationally('31101234567');   // '+31 (0) 10 123 4567'
$formatter->formatForTheNetherlands('441234567890'); // '+44 1234 567890'
$formatter->formatForTheNetherlands(null);           // null
```

**Adding spacing to a raw digit string directly:**

```php
$formatter->addSpaces('1234567');  // '123 45 67'
$formatter->addSpaces('1234');     // '12 34'
$formatter->addSpaces('111222');   // collapses the repeated-digit run as a single block
```

### Backend user context

This package has no configuration options and no console commands; it is used purely as an injectable service layer by package and application developers. To display a phone number stored in normalized form, inject `Formatter` and call `formatForTheNetherlands()` or `formatInternationally()` depending on the desired presentation. To accept and store free-form user input, normalize it first via `Normalizer::normalize()` before persisting, so that lookups and comparisons against stored numbers remain consistent regardless of how the number was originally entered.

