<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapEndDate extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->endDate(
            (self::isOnDemand($data)
                ? self::tryMapDate($data['acf']['runsUntil'] ?? null)
                : null
            )
            ?? self::tryMapEndDateFromEventSchedule($data)
        );
    }

    private static function tryMapEndDateFromEventSchedule(array $data): ?string
    {
        $endDates = array_values(
            array_filter(
                MapEventSchedule::discover($data, fn($startDate, $endDate, $description) => $endDate ?  $endDate : $startDate)
            )
        );
        usort($endDates, fn($a, $b) => $b <=> $a);
        return $endDates[0] ?? null;
    }
}
