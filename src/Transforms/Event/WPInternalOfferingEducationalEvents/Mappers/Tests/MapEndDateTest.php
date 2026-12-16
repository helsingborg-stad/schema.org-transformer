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

    #[TestDox('educationEvent::endDate(<availableUntil>) when availableUntil is provided')]
    public function testWithAvailableUntil(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEndDate(),
            '{"availableUntil":"20270305"}',
            Schema::educationEvent()->endDate('2027-03-04T23:00:00Z')
        );
    }

    #[TestDox('educationEvent::endDate(<availableUntil>) even when schedule exists')]
    public function testAvailableUntilIsPreferredOverSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEndDate(),
            '{
                "availableUntil":"20270305",
                "acf":{
                    "offeringType":{"slug":"sheduled"},
                    "occasions":[
                        {"date":"2027-01-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]
                }
            }',
            Schema::educationEvent()->endDate('2027-03-04T23:00:00Z')
        );
    }

    #[TestDox('educationEvent::endDate(<end date of the last schedule>) when availableUntil is not provided')]
    public function testWithSchedule(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEndDate(),
            '{
                "acf":{
                    "offeringType":{"slug":"sheduled"},
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]
                }
            }',
            Schema::educationEvent()->endDate('2027-03-11T19:30:00Z')
        );
    }
}
