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
    #[TestDox('educationEvent::eventSchedule([]) when acf is empty')]
    public function testMapEmpty(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{"acf":{}}',
            Schema::educationEvent()->eventSchedule([])
        );
    }

    #[TestDox('educationEvent::eventSchedule(<sorted and filtered occasions>) from acf["occasions"] when scheduled')]
    public function testMapOccasions(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf":{
                    "offeringType": {
                        "slug": "scheduled"
                    },
                    "occasions": [{
                        "date": "2026-12-31",
                        "startTime": "10:00",
                        "endTime": "11:00",
                        "description": "Pass 1"
                    },
                    {
                        "date": "2027-01-12",
                        "startTime": "09:00",
                        "endTime": "09:00",
                        "description": "Pass 2"
                    }]
                }
            }',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2026-12-31T09:00:00Z')
                    ->endDate('2026-12-31T10:00:00Z')
                    ->description('Pass 1'),
                Schema::schedule()
                    ->startDate('2027-01-12T08:00:00Z')
                    ->endDate('2027-01-12T08:00:00Z')
                    ->description('Pass 2'),
            ])
        );
    }

    #[TestDox('educationEvent::eventSchedule([]) when not scheduled')]
    public function testMapOccasionsWhenNotScheduled(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf":{
                    "offeringType":{"slug":"on-demand"},
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]}}',
            Schema::educationEvent()->eventSchedule([])
        );
    }
}
