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
                        self::assumeString($data['acf']['onlineAttendenceUrl'] ?? null)
                    ),
                    $this->tryCreateAction(
                        'RegisterAction',
                        match (self::assumeString($data['acf']['registrationMethod'] ?? '')) {
                            'link' => self::assumeString($data['acf']['registrationUrl'] ?? null),
                            'email' => self::tryMakeMailToLink(self::assumeString($data['acf']['registrationEmail'] ?? null)),
                            default => null,
                        },
                        self::assumeString($data['acf']['registrationInfo'] ?? null)
                    )?->endTime(self::tryMapDate($data['acf']['registrationDeadline'] ?? null))
                    ]
                )
            )
        );
    }

    private static function tryMakeMailToLink(?string $email): ?string
    {
        return $email ? "mailto:$email" : null;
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
