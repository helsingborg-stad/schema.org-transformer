<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventSchedule;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapEventSchedule::class)]
final class MapEventScheduleTest extends TestCase
{
    #[TestDox('event::eventSchedule is rebuilt in local time and sorted, skipping schedules without a start')]
    public function testItWorks(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{"eventSchedule": [
                {"@type": "Schedule", "startDate": "2026-12-20 18:00:00", "endDate": null, "description": null},
                {"@type": "Schedule", "startDate": "2026-12-13 18:00:00", "endDate": "2026-12-13 19:30:00", "description": "Premiär"},
                {"@type": "Schedule", "startDate": null}
            ]}',
            Schema::event()->eventSchedule([
                Schema::schedule()->startDate('2026-12-13 18:00:00')->endDate('2026-12-13 19:30:00')->description('Premiär'),
                Schema::schedule()->startDate('2026-12-20 18:00:00')->endDate(null)->description(null),
            ])
        );
    }
}
