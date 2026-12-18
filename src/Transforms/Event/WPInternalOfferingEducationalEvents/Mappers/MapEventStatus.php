<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\EducationEvent;

class MapEventStatus extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
           return $educationEvent->eventStatus(Schema::eventStatusType()::EventScheduled);
    }
}
