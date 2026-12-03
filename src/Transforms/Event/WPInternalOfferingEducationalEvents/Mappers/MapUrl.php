<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapUrl extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->url(
            $this->nonEmptyString($data['acf']['url'] ?? null)
            ?? $this->nonEmptyString($data['link'] ?? null)
        );
    }
}
