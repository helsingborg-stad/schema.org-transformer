<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapDescription;

#[CoversClass(MapDescription::class)]
final class MapDescriptionTest extends TestCase
{
    #[TestDox('educationEvent::description is taken from content["rendered"]')]
    public function testMapsDescription(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapDescription(),
            '{"content":{"rendered":"<p>Learn together</p>"}}',
            Schema::educationEvent()->description(['<p>Learn together</p>'])
        );
    }

    #[TestDox('educationEvent::description is taken from acf.video')]
    public function testMapsVideoDescription(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapDescription(),
            '{
                "content":{"rendered":"Watch this video"},
                "acf":{
                    "video":"http://example.com/video"
                }
            }',
            Schema::educationEvent()->description(['Watch this video','http://example.com/video'])
        );
    }
    #[TestDox('uses an empty description when rendered content is absent')]
    public function testMissingDescription(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapDescription(),
            '{}',
            Schema::educationEvent()->description([])
        );
    }
}
