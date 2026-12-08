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
        // Local times (Y-m-d H:i:s), as the other event transforms produce them.
        $schedules = array_values(
            array_filter(
                array_map(
                    fn ($schedule) => $this->tryParseLocalDate($schedule['startDate'] ?? null)
                        ? Schema::schedule()
                            ->startDate($this->tryParseLocalDate($schedule['startDate'] ?? null))
                            ->endDate($this->tryParseLocalDate($schedule['endDate'] ?? null))
                            ->description($schedule['description'] ?? null)
                        : null,
                    $data['eventSchedule'] ?? []
                )
            )
        );
        usort($schedules, fn ($schedule1, $schedule2) => $schedule1->getProperty('startDate') <=> $schedule2->getProperty('startDate'));
        return $event->eventSchedule($schedules);
    }

    private function tryParseLocalDate($date): ?string
    {
        $parsed = is_string($date) ? DateTime::createFromFormat('Y-m-d H:i:s', $date) : false;
        return $parsed ? $parsed->format('Y-m-d H:i:s') : null;
    }
}
