<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use SchemaTransformer\Transforms\TransformBase;

class MapIdentifier extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function __construct(TransformBase $transform)
    {
        parent::__construct($transform);
    }

    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $id = $data['id'] ?? null;

        return $educationEvent->identifier(
            empty($id) ? null : $this->formatId((string) $id)
        );
    }
}
