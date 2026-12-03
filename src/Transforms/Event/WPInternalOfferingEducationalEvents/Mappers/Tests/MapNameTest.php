<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapName;

#[CoversClass(MapName::class)]
final class MapNameTest extends TestCase
{
    #[TestDox('educationEvent::name is taken from the rendered WordPress title to the event name')]
    public function testMapsTitle(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapName(),
            '{"title":{"rendered":"Training for teachers"}}',
            Schema::educationEvent()->name('Training for teachers')
        );
    }
}
