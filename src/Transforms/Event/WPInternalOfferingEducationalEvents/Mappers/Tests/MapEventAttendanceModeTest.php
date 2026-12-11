<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventAttendanceMode;

#[CoversClass(MapEventAttendanceMode::class)]
final class MapEventAttendanceModeTest extends TestCase
{
    #[TestDox('educationEvent::eventAttendanceMode is taken from acf["attendancemode"]')]
    public function testMapsOnlineMode(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventAttendanceMode(),
            '{"acf":{"attendancemode":"online"}}',
            Schema::educationEvent()->eventAttendanceMode(
                Schema::eventAttendanceModeEnumeration()::OnlineEventAttendanceMode
            )
        );
    }
}
