<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents;

use Municipio\Schema\Schema;
use SchemaTransformer\Interfaces\AbstractDataTransform;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapAudience;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapDescription;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventAttendanceMode;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventSchedule;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapStartDate;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEndDate;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapIdentifier;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapImage;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapIsAccessibleForFree;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapLocation;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapName;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapOffers;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapPotentialAction;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapUrl;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapXCreatedBy;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapOrganizer;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventStatus;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapKeywords;
use SchemaTransformer\Transforms\TransformBase;

class WPInternalOfferingEducationalEventTransform extends TransformBase implements AbstractDataTransform
{
    public function transform(array $data): array
    {
            // new MapIdentifier($this),
            // new MapName(),
            // new MapDescription(),
            // new MapIsAccessibleForFree(),
            // new MapEventAttendanceMode(),
            // new MapStartDate(),
            // new MapEndDate(),
            // new MapOrganizer(),
            // new MapLocation(),
            // new MapImage(),
            // new MapEventSchedule($this),
            // new MapOffers(false), // Do not include products in offers
            // new MapEventStatus(),
            // new MapKeywords(),
            // new MapPhysicalAccessibilityFeatures(),
            // new MapXCreatedBy()

        $mappers = [
            new MapIdentifier($this),
            new MapName(),
            new MapDescription(),
            new MapUrl(),
            new MapEventAttendanceMode(),
            new MapEventSchedule(),
            new MapLocation(),
            new MapIsAccessibleForFree(),
            new MapOffers(),
            new MapAudience(),
            new MapPotentialAction(),
            new MapXCreatedBy(),
            new MapStartDate(),
            new MapEndDate(),
            new MapImage(),
            new MapOrganizer(),
            new MapEventStatus(),
            new MapKeywords(),
            // new MapPhysicalAccessibilityFeatures(),
            ];

            return array_map(
                static fn (array $item): array => array_reduce(
                    $mappers,
                    static fn ($educationEvent, $mapper) => $mapper->map($educationEvent, $item),
                    Schema::educationEvent()
                )->toArray(),
                array_values($data)
            );
    }
}
