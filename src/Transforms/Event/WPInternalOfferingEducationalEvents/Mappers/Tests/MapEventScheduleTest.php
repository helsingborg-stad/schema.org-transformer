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

    #[TestDox('educationEvent::eventSchedule(<sorted and filtered occasions and registrationDeadlines>) from acf["occasions"] and acf["registrationDeadlines"]')]
    public function testMapOccasionsAndRegistrationDeadlines(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf":{
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ],
                    "registrationDeadlines":[
                        {"date":"2027-03-11","deadlineLabel":"Deadline 2"},
                        {},
                        {"date":"2027-02-10","deadlineLabel":"Deadline 1"},
                        {"date":"2028-03-15","deadlineLabel":"Deadline 3"}
                    ]
                }
            }',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2027-02-10')
                    ->endDate(null)
                    ->description('Deadline 1'),
                Schema::schedule()
                    ->startDate('2027-02-10 08:15:00')
                    ->endDate('2027-02-10 11:45:00')
                    ->description('Morning'),
                Schema::schedule()
                    ->startDate('2027-03-11')
                    ->endDate(null)
                    ->description('Deadline 2'),
                Schema::schedule()
                    ->startDate('2027-03-11 20:15:00')
                    ->endDate('2027-03-11 20:30:00')
                    ->description('Evening'),
                Schema::schedule()
                    ->startDate('2028-03-15')
                    ->endDate(null)
                    ->description('Deadline 3'),
            ])
        );
    }
    #[TestDox('educationEvent::eventSchedule(<sorted and filtered occasions>) from acf["occasions"]')]
    public function testMapOccasions(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf":{
                    "occasions":[
                        {"date":"2027-03-11","startTime":"20:15","endTime":"20:30","description":"Evening"},
                        {},
                        {"date":"2027-02-10","startTime":"08:15","endTime":"11:45","description":"Morning"}
                    ]}}',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2027-02-10 08:15:00')
                    ->endDate('2027-02-10 11:45:00')
                    ->description('Morning'),
                Schema::schedule()
                    ->startDate('2027-03-11 20:15:00')
                    ->endDate('2027-03-11 20:30:00')
                    ->description('Evening'),
            ])
        );
    }

    #[TestDox('educationEvent::eventSchedule(<sorted and filtered registration deadlines>) from acf["registrationDeadlines"]')]
    public function testMapRegistrationDeadlines(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapEventSchedule(),
            '{
                "acf":{
                    "registrationDeadlines":[
                        {"date":"2027-03-11","deadlineLabel":"Deadline 2"},
                        {},
                        {"date":"2027-02-10","deadlineLabel":"Deadline 1"},
                        {"date":"2028-03-15","deadlineLabel":"Deadline 3"}
                    ]}}',
            Schema::educationEvent()->eventSchedule([
                Schema::schedule()
                    ->startDate('2027-02-10')
                    ->endDate(null)
                    ->description('Deadline 1'),
                Schema::schedule()
                    ->startDate('2027-03-11')
                    ->endDate(null)
                    ->description('Deadline 2'),
                Schema::schedule()
                    ->startDate('2028-03-15')
                    ->endDate(null)
                    ->description('Deadline 3'),
            ])
        );
    }
}
