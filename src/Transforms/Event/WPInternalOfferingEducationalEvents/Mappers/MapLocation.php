<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapLocation extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $name    = self::assumeString($data['acf']['locationName'] ?? null);
        $address = self::assumeString($data['acf']['locationAddress']['address'] ?? null);

        return $educationEvent->location(
            $name || $address
                ? [
                    Schema::place()
                        ->name($name)
                        ->address($address)
                        ->latitude($data['acf']['locationAddress']['lat'] ?? null)
                        ->longitude($data['acf']['locationAddress']['lng'] ?? null),
                ]
                : []
        );
    }
}
