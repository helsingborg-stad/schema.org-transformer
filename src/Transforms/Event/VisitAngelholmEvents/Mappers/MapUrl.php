<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;

class MapUrl extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        // The event's own website, or else its page on Visit Ängelholm.
        return $event->url(
            empty($data['url']) ? $data['x-permalink'] ?? null : $data['url']
        );
    }
}
