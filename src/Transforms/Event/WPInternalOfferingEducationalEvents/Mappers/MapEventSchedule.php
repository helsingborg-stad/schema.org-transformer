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
        return self::isScheduled($data)
            ? array_values(
                array_filter(
                    array_map(
                        fn($occasionData) => $cb(
                            self::tryMapDateTime(self::assumeString($occasionData['date'] ?? null), self::assumeString($occasionData['startTime'] ?? null)),
                            self::tryMapDateTime(self::assumeString($occasionData['date'] ?? null), self::assumeString($occasionData['endTime'] ?? null)),
                            self::assumeString($occasionData['description'] ?? '')
                        ),
                        self::assumeArray($data['acf']['occasions'] ?? [])
                    )
                )
            ) : [];
    }

    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->eventSchedule(
            self::fixupSchedules(
                self::discover(
                    $data,
                    fn($startDate, $endDate, $description) =>
                        Schema::schedule()
                            ->startDate($startDate)
                            ->endDate($endDate)
                            ->description($description)
                )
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
}
