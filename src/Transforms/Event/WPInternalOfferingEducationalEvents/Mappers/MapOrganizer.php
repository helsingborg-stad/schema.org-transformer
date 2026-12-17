<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\EducationEvent;

class MapOrganizer extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->organizer(
            array_values(
                array_map(
                    fn ($org) => Schema::organization()
                        ->name(self::assumeString($org['name'] ?? null)),
                    self::assumeArray($data['acf']['organizers'] ?? [])
                )
            )
        );
    }
}
