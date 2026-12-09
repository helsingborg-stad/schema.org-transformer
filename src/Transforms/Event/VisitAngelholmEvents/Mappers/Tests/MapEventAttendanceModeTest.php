<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventAttendanceMode;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapEventAttendanceMode::class)]
final class MapEventAttendanceModeTest extends TestCase
{
    #[TestDox('event::eventAttendanceMode keeps known modes and defaults to offline')]
    public function testItWorks(): void
    {
        $modes = Schema::eventAttendanceModeEnumeration();
        (new TestHelper())
            ->expectMapperToConvertSourceTo(
                new MapEventAttendanceMode(),
                '{"eventAttendanceMode": "https://schema.org/OnlineEventAttendanceMode"}',
                Schema::event()->eventAttendanceMode($modes::OnlineEventAttendanceMode)
            )
            ->expectMapperToConvertSourceTo(
                new MapEventAttendanceMode(),
                '{"eventAttendanceMode": "nonsense"}',
                Schema::event()->eventAttendanceMode($modes::OfflineEventAttendanceMode)
            );
    }
}
