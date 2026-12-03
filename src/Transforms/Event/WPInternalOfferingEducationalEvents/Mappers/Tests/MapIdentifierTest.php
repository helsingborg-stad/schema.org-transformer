<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapIdentifier;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\WPInternalOfferingEducationalEventTransform;

#[CoversClass(MapIdentifier::class)]
final class MapIdentifierTest extends TestCase
{
    #[TestDox('educationEvent::identifier is formatted with the WordPress record id and the configured prefix')]
    public function testFormatsIdentifier(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapIdentifier(new WPInternalOfferingEducationalEventTransform('offering-')),
            '{"id":34}',
            Schema::educationEvent()->identifier('offering-34')
        );
    }

    #[TestDox('educationEvent::identifier is left empty when the record id is missing')]
    public function testMissingIdentifier(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapIdentifier(new WPInternalOfferingEducationalEventTransform('offering-')),
            '{}',
            Schema::educationEvent()->identifier(null)
        );
    }
}
