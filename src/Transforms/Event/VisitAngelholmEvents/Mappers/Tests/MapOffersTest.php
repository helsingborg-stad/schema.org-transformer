<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapOffers;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

#[CoversClass(MapOffers::class)]
final class MapOffersTest extends TestCase
{
    #[TestDox('event::offers is rebuilt, with a price specification only when there is a numeric price')]
    public function testItWorks(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{"offers": [
                {"@type": "Offer", "url": "https://example.com/tickets", "priceSpecification": {"@type": "PriceSpecification", "name": "Vuxen", "price": 150, "priceCurrency": "SEK"}},
                {"@type": "Offer", "url": "https://example.com/info", "description": "<p>Köp på plats</p>", "priceSpecification": {"price": "gratis"}}
            ]}',
            Schema::event()->offers([
                Schema::offer()
                    ->url('https://example.com/tickets')
                    ->priceSpecification(Schema::priceSpecification()->name('Vuxen')->price(150)->priceCurrency('SEK')),
                Schema::offer()->url('https://example.com/info')->description('<p>Köp på plats</p>'),
            ])
        );
    }
}
