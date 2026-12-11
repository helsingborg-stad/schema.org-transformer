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
    #[TestWith([null])]
    #[TestWith([''])]
    #[TestWith(['invalid date string'])]
    #[TestWith(['2024-10-01T06:41:36.653Z'])]
    #[TestWith(['2024-10-01T18:00:00+02:00'])]
    #[TestWith(['2024-10-01 18:30'])]
    #[TestWith(['2024-10-01 18:30:25'])]
    #[TestWith(['2024-10-01 18:30:25.123'])]
    public function testFormatDateIsIdempotent(?string $input)
    {
        $date = DateUtils::formatDate($input);
        $this->assertSame($date, DateUtils::formatDate($date));
    }


    #[TestWith([null, null])]
    #[TestWith(['', null])]
    #[TestWith(['invalid date string', null])]
    public function testFormatDateWithInvalidInput(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::formatDate($input));
    }

    #[TestWith(['2024-10-01T06:41:36.653Z', '2024-10-01T06:41:36.653Z'])]
    public function testFormatDateWithUTCZulu(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::formatDate($input));
    }

    #[TestWith(['2024-10-01T18:00:00', '2024-10-01T16:00:00.000Z'])]
    #[TestWith(['2024-10-01T18:00:00+02:00', '2024-10-01T16:00:00.000Z'])]
    public function testFormatDateWithISO8601(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::formatDate($input));
    }

    #[TestWith(['2024-10-01 18:30', '2024-10-01T16:30:00.000Z'])]
    #[TestWith(['2024-10-01 18:30:25', '2024-10-01T16:30:25.000Z'])]
    #[TestWith(['2024-10-01 18:30:25.123', '2024-10-01T16:30:25.123Z'])]
    public function testFormatDateWithSwedishLocalTime(?string $input, ?string $expected)
    {
        $this->assertSame($expected, DateUtils::formatDate($input));
    }

    #[TestWith(['2024-10-01 12:30:00', '2024-10-01T10:30:00+00:00'])]
    public function testFormatDateCanBeParsedBack(string $input, string $expected)
    {
        $this->assertSame(
            $expected,
            (new DateTime(DateUtils::formatDate($input)))->format('c')
        );
    }
}
