<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventStatus;

#[CoversClass(MapEventStatus::class)]
final class MapEventStatusTest extends TestCase
{
    #[TestDox('educationEvent::eventStatus([]) is always EventScheduled')]
    public function testMapsEventStatus(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventStatus(),
            '{}',
            Schema::educationEvent()->eventStatus(Schema::eventStatusType()::EventScheduled)
        );
    }
}
