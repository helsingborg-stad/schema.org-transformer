<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapUrl;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapUrl::class)]
final class MapUrlTest extends TestCase
{
    #[TestDox('event::url is the event website, or else its page on Visit Ängelholm')]
    public function testItWorks(): void
    {
        (new TestHelper())
            ->expectMapperToConvertSourceTo(
                new MapUrl(),
                '{"url": "https://example.com", "x-permalink": "https://visit.example/evenemang/a/"}',
                Schema::event()->url('https://example.com')
            )
            ->expectMapperToConvertSourceTo(
                new MapUrl(),
                '{"url": "", "x-permalink": "https://visit.example/evenemang/a/"}',
                Schema::event()->url('https://visit.example/evenemang/a/')
            );
    }
}
