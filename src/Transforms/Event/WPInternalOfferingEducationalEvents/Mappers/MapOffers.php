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
            array_values(
                array_filter(
                    array_map(
                        fn($price) => is_array($price) && is_numeric($price['price'] ?? null)
                            ? Schema::offer()
                                ->priceSpecification(
                                    Schema::priceSpecification()
                                        ->name(self::assumeString($price['priceLabel'] ?? null))
                                        ->price($price['price'])
                                        ->priceCurrency('SEK')
                                )
                                ->name(self::assumeString($price['priceLabel'] ?? null))
                                ->description(self::assumeString($data['acf']['priceInfo'] ?? null))
                                ->url(self::assumeString($data['acf']['registrationUrl'] ?? null))
                            : null,
                        self::assumeArray($data['acf']['pricesList'] ?? [])
                    )
                )
            )
        );
    }
}
