<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Offer;
use Municipio\Schema\Schema;

class MapOffers extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->offers(
            self::mapOffers($data)
        );
    }

    public static function mapOffers(array $data): array // Offer[]
    {
        return array_values(
            array_filter([
                self::tryCreatePriceOffer($data),
                self::tryCreateBookingOffer($data)
            ])
        );
    }

    public static function tryCreatePriceOffer(array $data): ?Offer
    {
        $priceInfo = self::assumeString($data['acf']['priceInfo'] ?? null);
        return $priceInfo ? Schema::offer()
            ->description($priceInfo)
            ->priceSpecification(self::mapPriceSpecifications($data))
        : null;
    }

    public static function tryCreateBookingOffer(array $data): ?Offer
    {
        if (self::isOnDemand($data)) {
            $from  = self::tryMapDate($data['acf']['bookableFrom']);
            $until = self::tryMapDate($data['acf']['bookableUntil']);
            if ($from || $until) {
                return Schema::offer()
                    ->name('Bokning')
                    ->availabilityStarts($from)
                    ->availabilityEnds($until);
            }
        }
        return null;
    }

    public static function mapPriceSpecifications(array $data): array
    {
        if (self::assumeBool($data['acf']['isFree'] ?? null)) {
            return [];
        }
        return array_values(
            array_filter(
                array_map(
                    fn($price) => is_array($price) && is_numeric($price['price'] ?? null)
                        ? Schema::unitPriceSpecification()
                            ->name(self::assumeString($price['priceLabel'] ?? null))
                            ->price($price['price'])
                            ->priceCurrency('SEK')
                            ->unitText(self::assumeString($price['unitLabel'] ?? null))
                        : null,
                    self::assumeArray($data['acf']['prices'] ?? [])
                )
            )
        );
    }
}
