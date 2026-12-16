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
                    "registrationUrl":"https://register.example/",
                    "pricesList":[{
                        "priceLabel":"Student",
                        "price":20,
                        "unit":"per_occassion"
                    }],
                    "priceInfo":"Per participant"}}',
            Schema::educationEvent()->offers([
                Schema::offer()
                    ->name('Student')
                    ->url('https://register.example/')
                    ->description('Per participant')
                    ->priceSpecification(
                        Schema::priceSpecification()
                            ->name('Student')
                            ->price(20)
                            ->priceCurrency('SEK')
                            ->description('per tillfälle')
                    )
            ])
        );
    }

    #[TestDox('educationEvent::offers([...]) are mapped from price details and registration URL to an offer')]
    public function testSkipsFreePriceOffer(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{
                "acf":{
                    "isFree":true,
                    "registrationUrl":"https://register.example/",
                    "pricesList":[{
                        "priceLabel":"Student",
                        "price":20,
                        "unit":"per_occassion"
                    }],
                    "priceInfo":"Per participant"}}',
            Schema::educationEvent()->offers([])
        );
    }

    public function testMapsRegistrationDeadlineOffer(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapOffers(),
            '{"acf":{"registrationUrl":"https://register.example/","registrationDeadlines":[{"deadlineLabel":"Early bird","date":"2024-06-30"}],"registrationDeadlineInfo":"Register early"}}',
            Schema::educationEvent()->offers([
                Schema::offer()
                    ->name('Early bird')
                    ->url('https://register.example/')
                    ->description('Register early')
                    ->availabilityEnds('2024-06-29T22:00:00Z')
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
