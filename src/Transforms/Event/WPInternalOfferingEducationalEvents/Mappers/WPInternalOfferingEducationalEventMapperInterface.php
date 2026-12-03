<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;

interface WPInternalOfferingEducationalEventMapperInterface
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent;
}
