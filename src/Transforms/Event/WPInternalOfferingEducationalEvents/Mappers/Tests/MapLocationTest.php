<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapLocation;

#[CoversClass(MapLocation::class)]
final class MapLocationTest extends TestCase
{
    #[TestDox('educationEvent::location([...]) is mapped from the offering location name and address')]
    public function testMapsLocation(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapLocation(),
            '{
                "acf":{
                    "locationName":"City Hall",
                    "locationAddress":{
                        "address":"Main Street 1",
                        "lat":56.04,
                        "lng":12.69
                    }
                }
            }',
            Schema::educationEvent()->location([
                Schema::place()
                    ->name('City Hall')
                    ->address('Main Street 1')
                    ->latitude(56.04)
                    ->longitude(12.69)
            ])
        );
    }

    #[TestDox('educationEvent::location does not create a location from empty source fields')]
    public function testMissingLocation(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapLocation(),
            '{"acf":{"locationName":"","locationAddress":false}}',
            Schema::educationEvent()->location([])
        );
    }
}
