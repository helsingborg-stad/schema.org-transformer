<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapPotentialAction extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->potentialAction(
            array_values(
                array_filter(
                    [
                    $this->tryCreateAction(
                        'JoinAction',
                        $this->assumeNonEmptyString($data['acf']['onlineAttendenceUrl'] ?? null)
                    ),
                    $this->tryCreateAction(
                        'RegisterAction',
                        $this->assumeNonEmptyString($data['acf']['registrationUrl'] ?? null),
                        $this->assumeNonEmptyString($data['acf']['registrationInfo'] ?? null)
                    )
                    ]
                )
            )
        );
    }
    private function tryCreateAction(string $type, ?string $url, ?string $description = null)
    {
        return $url ?
            Schema::action()
                ->type($type)
                ->url($url)
                ->description($description)
            : null;
    }
}
