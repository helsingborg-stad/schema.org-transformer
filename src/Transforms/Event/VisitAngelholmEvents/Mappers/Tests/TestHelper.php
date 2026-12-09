<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;
use PHPUnit\Framework\Assert;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\VisitAngelholmEventMapperInterface;

class TestHelper extends Assert
{
    public function expectMapperToConvertSourceTo(
        VisitAngelholmEventMapperInterface $mapper,
        string $sourceJson,
        Event $expectedEvent,
        ?string $message = null
    ): TestHelper {
        $source = json_decode($sourceJson, true);
        $this->assertIsArray($source, 'Source data is invalid JSON');

        $this->assertEquals(
            $expectedEvent->toArray(),
            $mapper->map(Schema::event(), $source)->toArray(),
            $message ?: 'Mapper did not produce expected output for given source'
        );

        return $this;
    }
}
