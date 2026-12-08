<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventStatus;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapEventStatus::class)]
final class MapEventStatusTest extends TestCase
{
    #[TestDox('event::eventStatus keeps known statuses and defaults to scheduled')]
    public function testItWorks(): void
    {
        $status = Schema::eventStatusType();
        (new TestHelper())
            ->expectMapperToConvertSourceTo(
                new MapEventStatus(),
                '{"eventStatus": "https://schema.org/EventCancelled"}',
                Schema::event()->eventStatus($status::EventCancelled)
            )
            ->expectMapperToConvertSourceTo(new MapEventStatus(), '{}', Schema::event()->eventStatus($status::EventScheduled));
    }
}
