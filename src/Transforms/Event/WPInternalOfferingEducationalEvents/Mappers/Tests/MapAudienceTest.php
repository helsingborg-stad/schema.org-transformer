<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapAudience;

#[CoversClass(MapAudience::class)]
final class MapAudienceTest extends TestCase
{
    #[TestDox('educationEvent::audience is taken from acf["audienceNote"]')]
    public function testMapsAudienceNote(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapAudience(),
            '{
                "acf":{
                    "targetGroups":[{"name":"Teachers and school leaders"}],
                    "targetGroupComment":"School staff"
                }
            }',
            Schema::educationEvent()->audience([
                Schema::educationalAudience()
                    ->audienceType('Teachers and school leaders')
                    ->description('School staff')
            ])
        );
    }
}
