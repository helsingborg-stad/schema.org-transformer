<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapOffers extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->offers(
            array_values(
                array_map(
                    fn ($offer) => Schema::offer()
                        ->name($offer['name'] ?? null)
                        ->url($offer['url'] ?? null)
                        ->description($offer['description'] ?? null)
                        ->priceSpecification(
                            is_numeric($offer['priceSpecification']['price'] ?? null)
                                ? Schema::priceSpecification()
                                    ->name($offer['priceSpecification']['name'] ?? null)
                                    ->price($offer['priceSpecification']['price'] + 0)
                                    ->priceCurrency($offer['priceSpecification']['priceCurrency'] ?? 'SEK')
                                : null
                        ),
                    $data['offers'] ?? []
                )
            )
        );
    }
}
