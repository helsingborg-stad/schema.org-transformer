<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapUrl;

#[CoversClass(MapUrl::class)]
final class MapUrlTest extends TestCase
{
    #[TestDox('educationEvent::url prefers acf["url"] over link')]
    public function testPrefersOfferingUrl(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapUrl(),
            '{
                "link":"https://internal.example/offering/",
                "acf":{"externalUrl":"https://training.example/course"}
            }',
            Schema::educationEvent()->url('https://training.example/course')
        );
    }

    #[TestDox('educationEvent::url falls back to the WordPress offering URL')]
    public function testFallsBackToWordPressUrl(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapUrl(),
            '{"link":"https://internal.example/offering/","acf":{"externalUrl":""}}',
            Schema::educationEvent()->url('https://internal.example/offering/')
        );
    }
}
