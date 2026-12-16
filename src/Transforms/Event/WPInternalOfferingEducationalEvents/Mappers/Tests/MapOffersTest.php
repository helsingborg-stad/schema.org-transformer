<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapOffers;

#[CoversClass(MapOffers::class)]
final class MapOffersTest extends TestCase
{
    #[TestDox('educationEvent::offers([...]) are mapped from price details and registration URL to an offer')]
    public function testMapsPriceOffer(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{
                "acf":{
                    "prices":[{
                        "priceLabel":"Student",
                        "price":20,
                        "unit":"per_occassion",
                        "unitLabel":"per tillfälle"
                    }],
                    "priceInfo":"Per participant"}}',
            Schema::educationEvent()->offers([
                Schema::offer()
                    ->name('Per participant')
                    ->priceSpecification([
                        Schema::priceSpecification()
                            ->name('Student')
                            ->price(20)
                            ->priceCurrency('SEK')
                            ->description('per tillfälle')
                    ])
            ])
        );
    }

    #[TestDox('educationEvent::offers([...]) skips prices when isFree is true')]
    public function testIsFreeOffer(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{
                "acf":{
                    "isFree":true,
                    "pricesList":[{
                        "priceLabel":"Student",
                        "price":20,
                        "unit":"per_occassion"
                    }],
                    "priceInfo":"Per participant"}}',
            Schema::educationEvent()->offers([
                Schema::offer()
                    ->name('Per participant')
                    ->priceSpecification([])
            ])
        );
    }

    #[TestDox('educationEvent::offers([]) creates empty registration offers when no price is supplied')]
    public function testRegistrationOfferWithoutPrice(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{"acf":{"registrationUrl":"https://register.example/","pricesList":false}}',
            Schema::educationEvent()->offers([])
        );
    }
}
