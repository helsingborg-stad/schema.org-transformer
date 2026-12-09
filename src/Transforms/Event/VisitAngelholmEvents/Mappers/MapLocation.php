<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapLocation extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event
                ->location(
                    array_values(
                        array_filter(
                            array_map(
                                fn ($place) => empty($place['address'])
                                    ? null
                                    : Schema::place()
                                        ->name($place['name'] ?? null)
                                        ->address($place['address'])
                                        ->latitude($place['latitude'] ?? null)
                                        ->longitude($place['longitude'] ?? null),
                                $data['location'] ?? []
                            )
                        )
                    )
                );
    }
}
