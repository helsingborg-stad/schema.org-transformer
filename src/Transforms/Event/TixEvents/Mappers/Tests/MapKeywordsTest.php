<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Mappers\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\CoversClass;
use Municipio\Schema\Schema;
use SchemaTransformer\Transforms\Event\TixEvents\Mappers\MapKeywords;

#[CoversClass(MapKeywords::class)]
final class MapKeywordsTest extends TestCase
{
    #[TestDox('event::keywords is set from source->Dates->Categories&Tags')]
    public function testItWorks()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapKeywords(),
            '{
                "Dates": [
                    {
                        "Categories": "cat1",
                        "Tags": "tag1, tag2"
                    }
                ]
            }',
            Schema::event()
                ->keywords([
                    Schema::definedTerm()->name('cat1')->inDefinedTermSet(Schema::definedTermSet()->name('keywords')),
                    Schema::definedTerm()->name('tag1')->inDefinedTermSet(Schema::definedTermSet()->name('keywords')),
                    Schema::definedTerm()->name('tag2')->inDefinedTermSet(Schema::definedTermSet()->name('keywords'))
                ])
        );
    }
    public function testItIgnoresOrganisation()
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapKeywords(),
            '{
                "Organisation": "org1",
                "Dates": [
                    {
                        "Categories": "org1, cat1",
                        "Tags": "tag1, org1, tag2"
                    }
                ]
            }',
            Schema::event()
                ->keywords([
                    Schema::definedTerm()->name('cat1')->inDefinedTermSet(Schema::definedTermSet()->name('keywords')),
                    Schema::definedTerm()->name('tag1')->inDefinedTermSet(Schema::definedTermSet()->name('keywords')),
                    Schema::definedTerm()->name('tag2')->inDefinedTermSet(Schema::definedTermSet()->name('keywords'))
                ])
        );
    }
}
