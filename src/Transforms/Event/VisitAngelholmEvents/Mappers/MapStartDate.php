<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use DateTime;

class MapStartDate extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->startDate(
            self::tryParseIsoDate($data['startDate'] ?? null)
        );
    }

    /**
     * An ISO 8601 date with its offset, as the source gives it, or null if it doesn't parse.
     */
    public static function tryParseIsoDate($date): ?string
    {
        $parsed = is_string($date) ? DateTime::createFromFormat(DateTime::ATOM, $date) : false;
        return $parsed ? $parsed->format('c') : null;
    }
}
