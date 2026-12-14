<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPHeadLessEvents\Mappers\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\CoversClass;
use Municipio\Schema\Schema;
use SchemaTransformer\Transforms\Event\WPHeadLessEvents\Mappers\MapEventSchedule;
use SchemaTransformer\Transforms\Event\WPHeadLessEvents\WPHeadlessEventTransform;
use SchemaTransformer\Transforms\Event\WPHeadLessEvents\Mappers\Tests\TestHelper;

#[CoversClass(MapEventSchedule::class)]
final class MapEventScheduleTest extends TestCase
{
    #[TestDox('event::schedule is mapped from weekly acf.occasions for single occasions')]
    public function testSingleScheduleMapping()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf": {
                    "occasions": [
                        {
                            "repeat": "no",
                            "date": "20251001",
                            "startTime": "12:00:00",
                            "endTime": "15:00:00",
                            "url": ""
                        }
                    ]
                }
            }',
            Schema::event()->eventSchedule([
                Schema::schedule()
                    ->startDate('2025-10-01T10:00:00.000Z')
                    ->endDate('2025-10-01T13:00:00.000Z')
            ])
        );
    }

    #[TestDox('event::schedule is expanded from weekly acf.occasions')]
    public function testWeeklyScheduleMapping()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf": {
                    "occasions": [
                        {
                            "repeat": "byWeek",
                            "weeksInterval": 2,
                            "monthsInterval": 1,
                            "weekDays": [
                                "https://schema.org/Wednesday",
                                "https://schema.org/Thursday"
                            ],
                            "monthDay": "dag",
                            "monthDayNumber": 1,
                            "date": "20251001",
                            "untilDate": "20251031",
                            "startTime": "12:00:00",
                            "endTime": "15:00:00",
                            "url": ""
                        }
                    ]
                }
            }',
            Schema::event()->eventSchedule([
                Schema::schedule()
                    ->startDate('2025-10-01T10:00:00.000Z')
                    ->endDate('2025-10-01T13:00:00.000Z'),
                Schema::schedule()
                    ->startDate('2025-10-02T10:00:00.000Z')
                    ->endDate('2025-10-02T13:00:00.000Z'),
                Schema::schedule()
                    ->startDate('2025-10-15T10:00:00.000Z')
                    ->endDate('2025-10-15T13:00:00.000Z'),
                Schema::schedule()
                    ->startDate('2025-10-16T10:00:00.000Z')
                    ->endDate('2025-10-16T13:00:00.000Z'),
                Schema::schedule()
                    ->startDate('2025-10-29T11:00:00.000Z')
                    ->endDate('2025-10-29T14:00:00.000Z'),
                Schema::schedule()
                    ->startDate('2025-10-30T11:00:00.000Z')
                    ->endDate('2025-10-30T14:00:00.000Z')
            ])
        );
    }

    #[TestDox('does not fail when startTime or endTime is missing')]
    public function testMissingTimeHandling()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf": {
                    "occasions": [
                        {
                            "repeat": "no",
                            "date": "20251001",
                            "untilDate": "20251001",
                            "url": ""
                        }
                    ]
                }
            }',
            Schema::event()->eventSchedule([
                Schema::schedule()
                    ->startDate(null)
                    ->endDate(null)
            ])
        );
    }

    #[TestDox('does not fail when startDate or endDate is missing')]
    public function testMissingDateHandling()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf": {
                    "occasions": [
                        {
                            "repeat": "no",
                            "startTime": "12:00:00",
                            "endTime": "15:00:00",
                            "url": ""
                        }
                    ]
                }
            }',
            Schema::event()->eventSchedule([
                Schema::schedule()
                    ->startDate(null)
                    ->endDate(null)
            ])
        );
    }
}
