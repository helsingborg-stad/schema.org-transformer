<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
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
        $priceInfo = self::assumeString($data['acf']['priceInfo'] ?? null);
        return $priceInfo ? [Schema::offer()
            ->name($priceInfo)
            ->priceSpecification(self::mapPriceSpecifications($data))
        ] : [];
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
                        ? Schema::priceSpecification()
                            ->name(self::assumeString($price['priceLabel'] ?? null))
                            ->price($price['price'])
                            ->priceCurrency('SEK')
                            ->description(self::assumeString($price['unitLabel'] ?? null))
                        : null,
                    self::assumeArray($data['acf']['prices'] ?? [])
                )
            )
        );
    }
}
