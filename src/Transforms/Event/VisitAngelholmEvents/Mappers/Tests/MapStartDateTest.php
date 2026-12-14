<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapStartDate;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapStartDate::class)]
final class MapStartDateTest extends TestCase
{
    #[TestDox('event::startDate keeps the ISO 8601 date and its offset, and drops dates that do not parse')]
    public function testItWorks(): void
    {
        (new TestHelper())
            ->expectMapperToConvertSourceTo(
                new MapStartDate(),
                '{"startDate": "2026-12-13T18:00:00+01:00"}',
                Schema::event()->startDate('2026-12-13T17:00:00.000Z')
            )
            ->expectMapperToConvertSourceTo(
                new MapStartDate(),
                '{"startDate": "13 december 2026", "NOTE": "Will never occur in the wild"}',
                Schema::event()->startDate('2026-12-12T23:00:00.000Z')
            )
            ->expectMapperToConvertSourceTo(
                new MapStartDate(),
                '{"startDate": null}',
                Schema::event()->startDate(null)
            );
    }
}
