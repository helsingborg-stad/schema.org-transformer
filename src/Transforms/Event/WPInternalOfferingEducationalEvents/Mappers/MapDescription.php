<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapDescription extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->description(
            array_values(array_filter([
                self::assumeString($data['content']['rendered'] ?? null),
                self::assumeString($data['acf']['video'] ?? null)
            ]))
        );
    }
}
