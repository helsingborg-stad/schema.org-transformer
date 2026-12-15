<?php

declare(strict_types=1);

namespace SchemaTransformer\Util;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use DateTime;

#[CoversClass(DateUtils::class)]
final class DateUtilsTest extends TestCase
{
    #[TestWith(['20241001 064136'])]
    #[TestWith(['20241001 06:41:36'])]
    #[TestWith(['13 may 2026'])]
    public function testMapDateParsesWeirdStuff(string $weirdDate)
    {
        $this->assertNotNull(DateUtils::mapDate($weirdDate));
    }


    public function testMapDateParsesBackCorrectly()
    {
        for ($i = 0; $i < 120; $i++) {
            $date = new DateTime('now', new \DateTimeZone('Europe/Stockholm'));
            $date->modify("+$i month");
            $formatted = DateUtils::format($date);
            // constructing back the date using standard DateTime class is key for consumers
            $parsedBack = new DateTime($formatted);
            $this->assertSame(DateUtils::format($date), DateUtils::format($parsedBack));
        }
    }

    #[TestWith(['20241001 064136'])]
    #[TestWith(['2024-10-01T06:41:36Z'])]
    #[TestWith(['2024-10-01T06:41:36.653Z'])]
    #[TestWith(['2024-10-01T18:00:00+02:00'])]
    #[TestWith(['2024-10-01 18:30'])]
    #[TestWith(['2024-10-01 18:30:25'])]
    #[TestWith(['2024-10-01 18:30:25.123'])]
    public function testMapDateValidFormats(?string $input)
    {
        $this->assertNotNull(DateUtils::mapDate($input));
    }


    #[TestWith([null])]
    #[TestWith([''])]
    #[TestWith(['invalid date string'])]
    #[TestWith(['2024-10-01T06:41:36Z'])]
    #[TestWith(['2024-10-01T06:41:36.653Z'])]
    #[TestWith(['2024-10-01T18:00:00+02:00'])]
    #[TestWith(['2024-10-01 18:30'])]
    #[TestWith(['2024-10-01 18:30:25'])]
    #[TestWith(['2024-10-01 18:30:25.123'])]
    public function testMapDateIsIdempotent(?string $input)
    {
        $date = DateUtils::mapDate($input);
        $this->assertSame($date, DateUtils::mapDate($date));
    }


    #[TestWith([null, null])]
    #[TestWith(['', null])]
    #[TestWith(['invalid date string', null])]
    public function testMapDateWithInvalidInput(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::mapDate($input));
    }

    #[TestWith(['2024-10-01T06:41:36.653Z', '2024-10-01T06:41:36Z'])]
    #[TestWith(['2024-10-02T08:55:13Z', '2024-10-02T08:55:13Z'])]
    public function testMapDateWithUTCZulu(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::mapDate($input));
    }

    #[TestWith(['2024-10-01T18:00:00', '2024-10-01T16:00:00Z'])]
    public function testMapDateWithISO8601WithoutTimezoneOffset(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::mapDate($input));
    }

    #[TestWith(['2024-10-01T18:00:00+02:00', '2024-10-01T16:00:00Z'])]
    public function testMapDateWithISO8601(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::mapDate($input));
    }

    #[TestWith(['2024-10-01 18:30', '2024-10-01T16:30:00Z'])]
    #[TestWith(['2024-10-01 18:30:25', '2024-10-01T16:30:25Z'])]
    #[TestWith(['2024-10-01 18:30:25.123', '2024-10-01T16:30:25Z'])]
    #[TestWith(['20241001 183025', '2024-10-01T16:30:25Z'])]
    public function testMapDateWithDefaultSwedishLocalTime(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::mapDate($input));
    }

    #[TestWith(['2024-10-01 12:30:00', 'c', '2024-10-01T10:30:00+00:00'])]
    public function testMapDateResultIsFormattable(string $parseinput, string $thenFormat, string $expected)
    {
        $this->assertSame(
            $expected,
            (new DateTime(DateUtils::mapDate($parseinput)))->format($thenFormat)
        );
    }
}
