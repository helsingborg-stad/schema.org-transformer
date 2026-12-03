<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapAudience extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $note = $this->assumeNonEmptyString($data['acf']['audienceNote'] ?? null);
        return $educationEvent->audience(
            $note ? [Schema::educationalAudience()->audienceType($note)] : []
        );
    }
}
