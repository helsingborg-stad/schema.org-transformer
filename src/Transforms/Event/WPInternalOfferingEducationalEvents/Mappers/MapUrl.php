<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

class MapUrl extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->url(
            self::assumeString($data['acf']['externalUrl'] ?? null)
            ?? self::assumeString($data['link'] ?? null)
        );
    }
}
