<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapEventAttendanceMode extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event
                ->eventAttendanceMode(
                    match ($data['eventAttendanceMode'] ?? '') {
                        Schema::eventAttendanceModeEnumeration()::OnlineEventAttendanceMode => Schema::eventAttendanceModeEnumeration()::OnlineEventAttendanceMode,
                        Schema::eventAttendanceModeEnumeration()::MixedEventAttendanceMode => Schema::eventAttendanceModeEnumeration()::MixedEventAttendanceMode,
                        default => Schema::eventAttendanceModeEnumeration()::OfflineEventAttendanceMode,
                    }
                );
    }
}
