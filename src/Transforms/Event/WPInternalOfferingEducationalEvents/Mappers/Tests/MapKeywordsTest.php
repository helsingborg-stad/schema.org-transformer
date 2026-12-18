<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapKeywords;

#[CoversClass(MapKeywords::class)]
final class MapKeywordsTest extends TestCase
{
    #[TestDox('educationEvent::audience is taken from acf["audienceNote"] except when taxonomy is "organization"')]
    public function testMapsAudienceNote(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapKeywords(),
            '{
                "_embedded":{
                    "acf:term":[
                        {
                            "taxonomy": "subject",
                            "name": "Mathematics"
                        },
                        {
                            "taxonomy": "organization",
                            "name": "Some Organization"
                        },
                        {
                            "taxonomy": "audience",
                            "name": "Teachers"
                        },
                        {
                            "taxonomy": "subject",
                            "name": "Physics"
                        }
                    ]
                }
            }',
            Schema::educationEvent()->keywords([
                Schema::definedTerm()->name('Mathematics')
                    ->inDefinedTermSet(Schema::definedTermSet()->name('subject')),
                Schema::definedTerm()->name('Teachers')
                    ->inDefinedTermSet(Schema::definedTermSet()->name('audience')),
                Schema::definedTerm()->name('Physics')
                    ->inDefinedTermSet(Schema::definedTermSet()->name('subject'))
            ])
        );
    }
}
