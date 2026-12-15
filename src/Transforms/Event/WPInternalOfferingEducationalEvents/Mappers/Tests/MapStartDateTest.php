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

    #[TestDox('educationEvent::startDate(<start date of the first schedule>) when schedule is provided')]
    public function testWithSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapStartDate(),
            '{
                "acf":{
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ],
                    "registrationDeadlines":[
                        {"date":"2027-03-11","deadlineLabel":"Deadline 2"},
                        {"date":"2027-02-11","deadlineLabel":"Deadline 1"},
                        {"date":"2028-03-15","deadlineLabel":"Deadline 3"}
                    ]
                }
            }',
            Schema::educationEvent()->startDate('2027-02-10T07:15:00Z')
        );
    }
}
