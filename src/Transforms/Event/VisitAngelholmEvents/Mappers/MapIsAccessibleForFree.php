<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;

class MapIsAccessibleForFree extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->isAccessibleForFree(
            ($data['isAccessibleForFree'] ?? true) !== false
        );
    }
}
