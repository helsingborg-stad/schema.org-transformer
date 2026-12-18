<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapEventStatus extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->eventStatus(
            in_array($data['eventStatus'] ?? null, [
                Schema::eventStatusType()::EventCancelled,
                Schema::eventStatusType()::EventMovedOnline,
                Schema::eventStatusType()::EventPostponed,
                Schema::eventStatusType()::EventRescheduled,
                Schema::eventStatusType()::EventScheduled,
            ], true)
                ? $data['eventStatus']
                : Schema::eventStatusType()::EventScheduled
        );
    }
}
