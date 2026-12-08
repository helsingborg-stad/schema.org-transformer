<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapIdentifier;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapIdentifier::class)]
final class MapIdentifierTest extends TestCase
{
    #[TestDox('event::identifier is taken from identifier, with the transform prefix')]
    public function testItWorks(): void
    {
        (new TestHelper())
            ->expectMapperToConvertSourceTo(
                new MapIdentifier(new VisitAngelholmEventTransform()),
                '{"identifier": "AHLM-938"}',
                Schema::event()->identifier('AHLM-938')
            )
            ->expectMapperToConvertSourceTo(
                new MapIdentifier(new VisitAngelholmEventTransform('VA-')),
                '{"identifier": "AHLM-938"}',
                Schema::event()->identifier('VA-AHLM-938')
            )
            ->expectMapperToConvertSourceTo(
                new MapIdentifier(new VisitAngelholmEventTransform()),
                '{}',
                Schema::event()
            );
    }
}
