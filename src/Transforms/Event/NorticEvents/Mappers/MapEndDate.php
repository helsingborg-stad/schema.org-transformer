<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\NorticEvents\Mappers;

use Municipio\Schema\Event;
use SchemaTransformer\Util\DateUtils;

class MapEndDate extends AbstractNorticEventDataMapper
{
    public function map(Event $event, array $data): Event
    {
        $dates = array_filter(array_map(
            fn (array $show) => self::getShowEndDate($show),
            self::getShows($data)
        ));

        return $event->endDate($dates === [] ? null : DateUtils::formatDate(max($dates)));
    }
}
