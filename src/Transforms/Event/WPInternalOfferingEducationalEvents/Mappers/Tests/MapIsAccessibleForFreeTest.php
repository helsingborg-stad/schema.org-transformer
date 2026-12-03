<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapIsAccessibleForFree;

#[CoversClass(MapIsAccessibleForFree::class)]
final class MapIsAccessibleForFreeTest extends TestCase
{
    #[TestDox('educationEvent::isAccessibleForFree maps the explicit isFree flag')]
    public function testMapsFreeFlag(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapIsAccessibleForFree(),
            '{"acf":{"isFree":false}}',
            Schema::educationEvent()->isAccessibleForFree(false)
        );
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapIsAccessibleForFree(),
            '{"acf":{"isFree":true}}',
            Schema::educationEvent()->isAccessibleForFree(true)
        );
    }

    #[TestDox('educationEvent::isAccessibleForFree maps the absence of the isFree flag as false')]
    public function testMapsAbsenceOfFreeFlag(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapIsAccessibleForFree(),
            '{"acf":{}}',
            Schema::educationEvent()->isAccessibleForFree(false)
        );
    }
}
