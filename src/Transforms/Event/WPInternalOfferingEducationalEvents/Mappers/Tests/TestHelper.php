<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;
use PHPUnit\Framework\Assert;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\WPInternalOfferingEducationalEventMapperInterface;

class TestHelper extends Assert
{
    public function expectMapperToConvertSourceTo(
        WPInternalOfferingEducationalEventMapperInterface $mapper,
        string $sourceJson,
        EducationEvent $expectedEvent
    ): void {
        $source = json_decode($sourceJson, true, flags: JSON_THROW_ON_ERROR);
        $actual = $mapper->map(Schema::educationEvent(), $source);

        $this->assertEquals($expectedEvent->toArray(), $actual->toArray());
    }
}
