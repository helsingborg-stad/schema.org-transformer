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
                                        ->name($this->assumeNonEmptyString($price['priceLabel'] ?? null))
                                        ->price($price['price'])
                                        ->priceCurrency('SEK')
                                )
                                ->name($this->assumeNonEmptyString($price['priceLabel'] ?? null))
                                ->description($this->assumeNonEmptyString($data['acf']['priceInfo'] ?? null))
                                ->url($this->assumeNonEmptyString($data['acf']['registrationUrl'] ?? null))
                            : null,
                        $this->assumeArray($data['acf']['pricesList'] ?? [])
                    )
                )
            )
        );


        $acf              = $data['acf'] ?? [];
        $prices           = is_array($acf) ? ($acf['pricesList'] ?? []) : [];
        $registrationUrl  = is_array($acf) ? ($acf['registrationUrl'] ?? null) : null;
        $priceDescription = is_array($acf) ? ($acf['priceInfo'] ?? null) : null;
        $registrationUrl  = is_string($registrationUrl) && $registrationUrl !== ''
            ? $registrationUrl
            : null;
        $priceDescription = is_string($priceDescription) && $priceDescription !== ''
            ? $priceDescription
            : null;

        $offers = [];
        if (is_array($prices)) {
            foreach ($prices as $price) {
                if (!is_array($price) || !is_numeric($price['price'] ?? null)) {
                    continue;
                }

                $specification = Schema::priceSpecification()
                    ->price($price['price'])
                    ->priceCurrency('SEK');

                $offer = Schema::offer()
                    ->url($registrationUrl)
                    ->priceSpecification($specification);

                if (is_string($price['priceLabel'] ?? null) && $price['priceLabel'] !== '') {
                    $offer->name($price['priceLabel']);
                    $specification->name($price['priceLabel']);
                }

                if ($priceDescription !== null) {
                    $offer->description($priceDescription);
                }

                $offers[] = $offer;
            }
        }

        if ($offers === [] && $registrationUrl !== null) {
            $offers[] = Schema::offer()->url($registrationUrl);
        }

        return $educationEvent->offers($offers);
    }
}
