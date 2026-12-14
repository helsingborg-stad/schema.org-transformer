<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use DateTime;
use Municipio\Schema\Schema;

class MapEventSchedule extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        $schedules = array_values(
            array_filter(
                array_map(
                    fn ($schedule) => self::mapDate($schedule['startDate'] ?? null)
                        ? Schema::schedule()
                            ->startDate(self::mapDate($schedule['startDate'] ?? null))
                            ->endDate(self::mapDate($schedule['endDate'] ?? null))
                            ->description($schedule['description'] ?? null)
                        : null,
                    $data['eventSchedule'] ?? []
                )
            )
        );
        usort($schedules, fn ($schedule1, $schedule2) => $schedule1->getProperty('startDate') <=> $schedule2->getProperty('startDate'));
        return $event->eventSchedule($schedules);
    }
}
