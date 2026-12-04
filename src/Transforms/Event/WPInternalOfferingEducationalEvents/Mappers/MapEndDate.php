<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapEndDate extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $endDates = array_values(
            array_filter(
                MapEventSchedule::discover($data, fn($startDate, $endDate, $description) => $endDate ?  $endDate : $startDate)
            )
        );
        usort($endDates, fn($a, $b) => $b <=> $a);
        return $educationEvent->endDate(
            $endDates[0] ?? null
        );
    }
}
