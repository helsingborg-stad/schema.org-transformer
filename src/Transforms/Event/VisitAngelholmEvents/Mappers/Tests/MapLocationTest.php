<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapLocation;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapLocation::class)]
final class MapLocationTest extends TestCase
{
    #[TestDox('event::location keeps places that have an address')]
    public function testItWorks(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapLocation(),
            '{"location": [
                {"@type": "Place", "name": "Ängelholms kyrka", "address": "Kyrkogatan 1, Ängelholm", "latitude": 56.24, "longitude": 12.86},
                {"@type": "Place", "name": "Utan adress"}
            ]}',
            Schema::event()->location([
                Schema::place()->name('Ängelholms kyrka')->address('Kyrkogatan 1, Ängelholm')->latitude(56.24)->longitude(12.86),
            ])
        );
    }
}
