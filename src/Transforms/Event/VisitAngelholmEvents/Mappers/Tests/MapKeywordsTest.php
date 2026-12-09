<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapKeywords;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapKeywords::class)]
final class MapKeywordsTest extends TestCase
{
    #[TestDox('event::keywords keeps terms that have a name and a term set')]
    public function testItWorks(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapKeywords(),
            '{"keywords": [
                {"@type": "DefinedTerm", "name": "Konsert", "inDefinedTermSet": {"@type": "DefinedTermSet", "name": "category"}},
                {"@type": "DefinedTerm", "name": "Utan set"}
            ]}',
            Schema::event()->keywords([
                Schema::definedTerm()->name('Konsert')->inDefinedTermSet(Schema::definedTermSet()->name('category')),
            ])
        );
    }
}
