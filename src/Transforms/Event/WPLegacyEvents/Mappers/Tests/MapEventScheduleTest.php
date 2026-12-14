<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPLegacyEvents\Mappers\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\CoversClass;
use Municipio\Schema\Schema;
use SchemaTransformer\Transforms\Event\WPLegacyEvents\Mappers\Tests\TestHelper;
use SchemaTransformer\Transforms\Event\WPLegacyEvents\Mappers\MapEventSchedule;

#[CoversClass(MapEventSchedule::class)]
final class MapEventScheduleTest extends TestCase
{
    #[TestDox('event::eventSchedule([]) when occasions is empty or missing')]
    public function testEmptyOccasions()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "all_occasions": []
            }',
            Schema::event()
            ->eventSchedule([])
        );
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "id": 123
            }',
            Schema::event()
            ->eventSchedule([])
        );
    }

    #[TestDox('event::eventSchedule is taken from source-all_occasions')]
    public function testMapEventSchedule()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "all_occasions": [
                {
                    "start_date": "2030-02-11 15:15",
                    "end_date": "2030-02-11 16:30",
                    "door_time": null,
                    "status": "scheduled",
                    "occ_exeption_information": null,
                    "content_mode": "master",
                    "content": "Ignored descriptions since content is not custom",
                    "location_mode": null,
                    "location": null
                },
                {
                    "start_date": "2040-02-18 15:15",
                    "end_date": "2040-02-18 16:30",
                    "door_time": null,
                    "status": "rescheduled",
                    "occ_exeption_information": null,
                    "content_mode": "custom",
                    "content": "A custom description",
                    "location_mode": null,
                    "location": null
                },
                {
                    "start_date": "2030-03-04 15:15",
                    "end_date": "2030-03-04 16:30",
                    "door_time": null,
                    "status": "cancelled",
                    "occ_exeption_information": null,
                    "content_mode": null,
                    "content": null,
                    "location_mode": null,
                    "location": null
                }
                ]
            }',
            Schema::event()
                ->eventSchedule([
                    Schema::schedule()
                        ->startDate('2030-02-11T14:15:00.000Z')
                        ->endDate('2030-02-11T15:30:00.000Z')
                        ->url(null),
                    Schema::schedule()
                        ->startDate('2040-02-18T14:15:00.000Z')
                        ->endDate('2040-02-18T15:30:00.000Z')
                        ->description('A custom description')
                        ->url(null),
                    Schema::schedule()
                        ->startDate('2030-03-04T14:15:00.000Z')
                        ->endDate('2030-03-04T15:30:00.000Z')
                        ->url(null),
                ])
        );
    }

    #[TestDox('event::eventSchedule falls back to occasions when all_occasions is missing')]
    public function testMapEventScheduleFromOccasions()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "occasions": [
                    {
                        "start_date": "2026-10-17 10:55",
                        "end_date": "2026-10-17 23:55",
                        "content_mode": "master",
                        "booking_link": null
                    }
                ]
            }',
            Schema::event()
                ->eventSchedule([
                    Schema::schedule()
                        ->startDate('2026-10-17T08:55:00.000Z')
                        ->endDate('2026-10-17T21:55:00.000Z')
                        ->url(null),
                ])
        );
    }
}
