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
                    ->description('Per participant')
                    ->priceSpecification([
                        Schema::unitPriceSpecification()
                            ->name('Student')
                            ->price(20)
                            ->priceCurrency('SEK')
                            ->unitText('per tillfälle')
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
                    ->description('Per participant')
                    ->priceSpecification([])
            ])
        );
    }

    public function testBookingOffer(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{
                "acf":{
                    "offeringType":{"slug":"on-demand"},
                    "bookableFrom":"20240101",
                    "bookableUntil":"20240131"
                }
            }',
            Schema::educationEvent()->offers([
                Schema::offer()
                    ->name('Bokning')
                    ->availabilityStarts('2023-12-31T23:00:00Z')
                    ->availabilityEnds('2024-01-30T23:00:00Z')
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
