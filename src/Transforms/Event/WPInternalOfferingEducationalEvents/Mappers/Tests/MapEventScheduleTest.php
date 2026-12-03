<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEventSchedule;

#[CoversClass(MapEventSchedule::class)]
final class MapEventScheduleTest extends TestCase
{
    #[TestDox('educationEvent::eventSchedule([...] is taken from acf["occasions"] and maps each occasion to a eventSchedule')]
    public function testMapsOccasion(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{"acf":{"occasions":[{"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}]}}',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2027-02-10 08:15:00')
                    ->endDate('2027-02-10 11:45:00')
                    ->description('Morning')
            ])
        );
    }

    #[TestDox('does not invent an end time when the source has none')]
    public function testMissingEndTime(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{"acf":{"occasions":[{"date":"2026-12-01","startTime":"09:45","endTime":null}]}}',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2026-12-01 09:45:00')
                    ->endDate(null)
                    ->description(null)
            ])
        );
    }

    #[TestDox('ignores occasions with an invalid date')]
    public function testIgnoresInvalidDate(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{"acf":{"occasions":[{"date":"not-a-date","startTime":"08:15"}]}}',
            Schema::educationEvent()->eventSchedule([])
        );
    }
}
