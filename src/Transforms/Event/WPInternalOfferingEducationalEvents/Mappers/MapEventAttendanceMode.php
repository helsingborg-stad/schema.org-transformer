<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapEventAttendanceMode extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->eventAttendanceMode(match ($data['acf']['attendancemode'] ?? null) {
            'online' => Schema::eventAttendanceModeEnumeration()::OnlineEventAttendanceMode,
            'offline' => Schema::eventAttendanceModeEnumeration()::OfflineEventAttendanceMode,
            'mixed' => Schema::eventAttendanceModeEnumeration()::MixedEventAttendanceMode,
            default => null,
        });
    }
}
