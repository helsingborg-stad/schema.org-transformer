<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapOrganizer extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->organizer(
            array_values(
                array_filter(
                    array_map(
                        fn ($organizer) => empty($organizer['name'])
                            ? null
                            : Schema::organization()
                                ->name($organizer['name'])
                                ->url($organizer['url'] ?? null)
                                ->email($organizer['email'] ?? null)
                                ->telephone($organizer['telephone'] ?? null),
                        $data['organizer'] ?? []
                    )
                )
            )
        );
    }
}
