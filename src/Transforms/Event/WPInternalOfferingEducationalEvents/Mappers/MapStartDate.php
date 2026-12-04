<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapStartDate extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $startDates = array_values(
            array_filter(
                MapEventSchedule::discover($data, fn($startDate, $endDate, $description) => $startDate)
            )
        );
        usort($startDates, fn($a, $b) => $a <=> $b);
        return $educationEvent->startDate(
            $startDates[0] ?? null
        );
    }
}
