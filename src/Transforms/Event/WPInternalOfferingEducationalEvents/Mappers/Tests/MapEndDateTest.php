<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapEndDate;

#[CoversClass(MapEndDate::class)]
final class MapEndDateTest extends TestCase
{
    #[TestDox('educationEvent::endDate(null) when no schedule is provided')]
    public function testNoSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEndDate(),
            '{"id":1}',
            Schema::educationEvent()->endDate(null)
        );
    }

    #[TestDox('educationEvent::endDate(<end date of the last schedule>) when schedule is provided')]
    public function testWithSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEndDate(),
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
            Schema::educationEvent()->endDate('2028-03-14T23:00:00Z')
        );
    }
}
