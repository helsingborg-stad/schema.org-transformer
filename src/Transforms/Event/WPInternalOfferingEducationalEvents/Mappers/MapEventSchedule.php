<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Exception;
use TypeError;
use DateTime;
use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapEventSchedule extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->eventSchedule(
            self::fixupSchedules(
                array_merge(
                    self::mapSchedulesFromOccasions($data),
                    self::mapSchedulesFromRegistrationDeadlines($data)
                )
            )
        );
    }

    private static function mapSchedulesFromOccasions(array $data): array
    {
        return self::fixupSchedules(
            array_map(
                fn($occasionData) => Schema::schedule()
                    ->startDate(self::tryParseDateTime($occasionData['date'] ?? '', $occasionData['startTime'] ?? '')?->format('Y-m-d H:i:s'))
                    ->endDate(self::tryParseDateTime($occasionData['date'] ?? '', $occasionData['endTime'] ?? '')?->format('Y-m-d H:i:s'))
                    ->description($occasionData['description'] ?? ''),
                $data['acf']['occasions'] ?? []
            )
        );
    }

    private static function mapSchedulesFromRegistrationDeadlines(array $data): array
    {
        return self::fixupSchedules(
            array_map(
                fn($occasionData) => Schema::schedule()
                    ->startDate(self::tryParseDate($occasionData['date'] ?? '')?->format('Y-m-d'))
                    ->endDate(null)
                    ->description($occasionData['deadlineLabel'] ?? 'Sista ansökningsdag'),
                $data['acf']['registrationDeadlines'] ?? []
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


    public static function tryParseDate(mixed $date): ?DateTime
    {
        return (self::parseDate($date, 'Y-m-d') ?? self::parseDate($date, 'Ymd'))
            ?->setTime(0, 0, 0);
    }

    public static function tryParseDateTime(string $date, string $time): ?DateTime
    {
        return self::parseDate($date . ' ' . $time, 'Y-m-d H:i')
            ?? self::parseDate($date . ' ' . $time, 'Ymd H:i')
            ?? null;
    }

    private static function parseDate(mixed /* but string */ $date, string $format): ?DateTime
    {
        try {
            $parsed = DateTime::createFromFormat($format, $date);
            if (!$parsed) {
                return null;
            }
            return $parsed;
        } catch (Exception | TypeError $e) {
            return null;
        }
    }
}
