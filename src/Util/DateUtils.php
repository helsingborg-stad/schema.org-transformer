<?php

declare(strict_types=1);

namespace SchemaTransformer\Util;

use DateTime;
use DateTimeZone;
use DateTimeImmutable;
use DateException;

class DateUtils
{
    public static function formatDate(?string $date, string $timezone = 'Europe/Stockholm'): ?string
    {
        return self::toUTCZuluDate($date, $timezone);
    }

    /**
     * Formats a date string into UTC with milliseconds.
     * Fuzzy formats are handled as if timezone is Europe/Stockholm, with a
     * time difference typically 2 hours.
     * Example:
     *  - 2024-10-01 18:30:25.123 -> 2024-10-01T16:30:25.123Z
     *
     * @param string|null $date The input date string.
     * @param string $timezone The timezone of the input date string.
     * @return string|null The formatted date string in UTC or null if invalid.
     */
    public static function toUTCZuluDate(?string $date, string $timezone = 'Europe/Stockholm'): ?string
    {
        if (empty($date)) {
            return null;
        }
        try {
            $date = new DateTimeImmutable($date, new DateTimeZone($timezone));
            return $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z');
        } catch (DateException $e) {
            return null;
        }
    }
    public static function toLocalDate(?string $date, string $sourceTimezone = 'UTC', string $targetTimezone = 'Europe/Stockholm'): ?string
    {
        if (empty($date)) {
            return null;
        }

        $datetime = new DateTime($date, new DateTimeZone($sourceTimezone));
        $datetime->setTimezone(new DateTimeZone($targetTimezone));
        // return $datetime->format("Y-m-d\TH:i:sP");
        return $datetime->format("Y-m-d\TH:i:s");
    }
}
