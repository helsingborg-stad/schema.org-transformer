<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapIsAccessibleForFree;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapIsAccessibleForFree::class)]
final class MapIsAccessibleForFreeTest extends TestCase
{
    #[TestDox('event::isAccessibleForFree is copied, and defaults to true')]
    public function testItWorks(): void
    {
        (new TestHelper())
            ->expectMapperToConvertSourceTo(new MapIsAccessibleForFree(), '{"isAccessibleForFree": false}', Schema::event()->isAccessibleForFree(false))
            ->expectMapperToConvertSourceTo(new MapIsAccessibleForFree(), '{"isAccessibleForFree": true}', Schema::event()->isAccessibleForFree(true))
            ->expectMapperToConvertSourceTo(new MapIsAccessibleForFree(), '{}', Schema::event()->isAccessibleForFree(true));
    }
}
