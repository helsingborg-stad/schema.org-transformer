<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\NorticEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;
use SchemaTransformer\Util\DateUtils;

class MapEventSchedule extends AbstractNorticEventDataMapper
{
    public function map(Event $event, array $data): Event
    {
        $schedules = array_map(
            fn (array $show) => Schema::schedule()
                ->startDate(DateUtils::formatDate($show['startDate'] ?? null))
                ->endDate(DateUtils::formatDate(self::getShowEndDate($show)))
                ->url($show['link'] ?? null),
            self::getShows($data)
        );

        return $event->eventSchedule($schedules);
    }
}
