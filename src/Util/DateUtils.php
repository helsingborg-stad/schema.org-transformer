<?php

declare(strict_types=1);

namespace SchemaTransformer\Util;

use DateTime;
use DateTimeZone;

class DateUtils
{
    /**
     * Formats a date object into ISO 8601/UTC/RFC3339 with second resolution.
     *
     * @param DateTime $date The input date string.
     * @return string|null The formatted date string in UTC (Zulu time).
     */

    public static function format(DateTime $date): string
    {
        return $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');
        // return $date->setTimezone(new DateTimeZone('UTC'))->format(DateTime::RFC3339);
    }

    /**
     * Parses a date string assumed to be in timezone local time and converts it to UTC with milliseconds.
     * @param mixed $date The input date string.
     * @param string $timezone The timezone of the input date string.
     * @return string|null The formatted date string in UTC or null if invalid.
     */
    public static function mapDate(mixed $date, string $timezone = 'Europe/Stockholm'): ?string
    {
        try {
            return (is_string($date) && !empty($date) ?
                self::format(new DateTime($date, new DateTimeZone($timezone)))
                : null
            );
        } catch (\DateException $e) {
            return null;
        }
    }
}
