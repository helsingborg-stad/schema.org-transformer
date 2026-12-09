<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapImage extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->image(
            array_values(
                array_filter(
                    array_map(
                        fn ($a) => empty($a['url'])
                            ? null
                            : Schema::imageObject()
                                ->url($a['url'])
                                ->name($a['name'] ?? null)
                                ->description($a['description'] ?? null)
                                ->caption($a['caption'] ?? null),
                        $data['image'] ?? []
                    )
                )
            )
        );
    }
}
