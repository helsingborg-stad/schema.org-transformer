<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapStartDate;

#[CoversClass(MapStartDate::class)]
final class MapStartDateTest extends TestCase
{
    #[TestDox('educationEvent::startDate(null) when no schedule is provided')]
    public function testNoSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapStartDate(),
            '{"id":1}',
            Schema::educationEvent()->startDate(null)
        );
    }

    #[TestDox('educationEvent::startDate(<runsFrom>) when on-demand')]
    public function testWithAvailableFrom(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapStartDate(),
            '{
                "acf":{
                    "offeringType":{"slug":"on-demand"},
                    "runsFrom": "20270305"
                }
            }',
            Schema::educationEvent()->startDate('2027-03-04T23:00:00Z')
        );
    }

    #[TestDox('educationEvent::startDate(<runsFrom>) when on-demand even with occasions')]
    public function testRunsFromEvenWithOccasions(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapStartDate(),
            '{
                "acf":{
                    "runsFrom":"20270305",
                    "offeringType":{"slug":"on-demand"},
                    "occasions":[
                        {"date":"2027-01-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]
                }
            }',
            Schema::educationEvent()->startDate('2027-03-04T23:00:00Z')
        );
    }

    #[TestDox('educationEvent::startDate(<start date of the first schedule>) when scheduled')]
    public function testWithSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapStartDate(),
            '{
                "acf":{
                    "offeringType":{"slug":"scheduled"},
                    "runsFrom":"20210101",
                    "bookableFrom":"20210101",
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]
                }
            }',
            Schema::educationEvent()->startDate('2027-02-10T07:15:00Z')
        );
    }
}
