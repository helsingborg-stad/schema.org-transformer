<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapXCreatedBy;

#[CoversClass(MapXCreatedBy::class)]
final class MapXCreatedByTest extends TestCase
{
    #[TestDox('sets the source identifier on the event')]
    public function testSetsCreatedBy(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapXCreatedBy(),
            '{}',
            Schema::educationEvent()->setProperty(
                'x-created-by',
                'municipio://schema.org-transformer/wp-internal-offering-educational-events'
            )
        );
    }
}
