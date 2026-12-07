<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapOrganizer;

#[CoversClass(MapOrganizer::class)]
final class MapOrganizerTest extends TestCase
{
    #[TestDox('educationEvent::organizer([...]) is mapped from the organization taxonomy')]
    public function testMapsOrganization(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOrganizer(),
            '{"_embedded":{"acf:term":[{"taxonomy":"category","name":"Ignored"},{"taxonomy":"organization","name":"Education Department","link":"https://example.com/education"}]}}',
            Schema::educationEvent()->organizer([
                Schema::organization()
                    ->name('Education Department')
                    ->url('https://example.com/education')
            ])
        );
    }

    #[TestDox('educationEvent::organizer([]) when there is no organization taxonomy')]
    public function testMissingOrganization(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOrganizer(),
            '{"_embedded":{"acf:term":[{"taxonomy":"category","name":"Education Department"}]}}',
            Schema::educationEvent()->organizer([])
        );
    }

    #[TestDox('educationEvent::organizer([]) when the organization has no name')]
    public function testOrganizationWithoutName(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOrganizer(),
            '{"_embedded":{"acf:term":[{"taxonomy":"organization","link":"https://example.com/education"}]}}',
            Schema::educationEvent()->organizer([])
        );
    }
}
