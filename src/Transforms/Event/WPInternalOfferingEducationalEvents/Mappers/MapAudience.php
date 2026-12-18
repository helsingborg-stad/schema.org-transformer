<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapAudience extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->audience(
            array_values(
                array_map(
                    fn($group) => Schema::educationalAudience()
                        ->audienceType(self::assumeString($group['name'] ?? null))
                        ->description(self::assumeString($data['acf']['targetGroupComment'] ?? null)),
                    $data['acf']['targetGroups'] ?? []
                )
            )
        );
    }
}
