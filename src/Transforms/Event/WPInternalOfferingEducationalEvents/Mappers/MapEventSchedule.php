<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Exception;
use TypeError;
use DateTime;
use DateTimeZone;
use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapEventSchedule extends AbstractWPInternalOfferingEducationalEventMapper
{
    public static function discover(array $data, callable $cb): array
    {
        return array_merge(
            array_map(
                fn($occasionData) => $cb(
                    self::tryMapDateTime($occasionData['date'] ?? null, $occasionData['startTime'] ?? '00:00:00'),
                    self::tryMapDateTime($occasionData['date'] ?? null, $occasionData['endTime'] ?? '00:00:00'),
                    $occasionData['description'] ?? ''
                ),
                $data['acf']['occasions'] ?? []
            ),
            array_map(
                fn($deadlineData) => $cb(
                    self::tryMapDate($deadlineData['date'] ?? ''),
                    null,
                    $deadlineData['deadlineLabel'] ?? 'Sista ansökningsdag'
                ),
                $data['acf']['registrationDeadlines'] ?? []
            ),
        );
    }

    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->eventSchedule(
            self::fixupSchedules(
                self::discover($data, fn($startDate, $endDate, $description) => Schema::schedule()
                    ->startDate($startDate)
                    ->endDate($endDate)
                    ->description($description))
            )
        );
    }

    private static function fixupSchedules(array $schedules): array
    {
        $filtered = array_filter(
            $schedules,
            fn($schedule) => $schedule->getProperty('startDate') !== null
        );
        usort($filtered, fn ($schedule1, $schedule2) => $schedule1->getProperty('startDate') <=> $schedule2->getProperty('startDate'));
        return $filtered;
    }


    public static function tryMapDate(mixed $date): ?string
    {
        return self::tryFormatDate(
            self::tryParseDate($date, 'Y-m-d')?->setTime(0, 0, 0, 0)
            ?? self::tryParseDate($date, 'Ymd')?->setTime(0, 0, 0, 0)
            ?? null
        );
    }

    public static function tryMapDateTime(?string $date, ?string $time): ?string
    {
        return !(empty($date) || empty($time))
            ? self::tryFormatDate(
                self::tryParseDate($date . ' ' . $time, 'Y-m-d H:i')
                ?? self::tryParseDate($date . ' ' . $time, 'Ymd H:i')
                ?? null
            )
            : null;
    }

    public static function tryFormatDate(?DateTime $date): string|null
    {
        return $date !== null
            ? $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z')
            : null;

        // return $date !== null ? $date->format("Y-m-d\TH:i:s\Z") : null;
    }

    private static function tryParseDate(mixed /* but string */ $date, string $format): ?DateTime
    {
        try {
            $parsed = DateTime::createFromFormat($format, $date, new DateTimeZone('Europe/Stockholm'));
            if (!$parsed) {
                return null;
            }
            return $parsed;
        } catch (Exception | TypeError $e) {
            return null;
        }
    }
}
