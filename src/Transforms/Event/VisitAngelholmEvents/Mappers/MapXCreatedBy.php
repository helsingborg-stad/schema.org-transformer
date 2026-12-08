<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\VisitAngelholmEventTransform;

class MapXCreatedBy extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->setProperty('x-created-by', VisitAngelholmEventTransform::CREATED_BY);
    }
}
