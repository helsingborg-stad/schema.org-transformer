<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use DateTimeImmutable;
use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapEventSchedule extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        $occasions = $data['acf']['occasions'] ?? [];
        $schedules = [];

        if (is_array($occasions)) {
            foreach ($occasions as $occasion) {
                if (!is_array($occasion)) {
                    continue;
                }

                $date = $occasion['date'] ?? null;
                if (!is_string($date) || $date === '') {
                    continue;
                }

                $startDate = $this->formatDateTime($date, $occasion['startTime'] ?? null, true);
                $endDate   = $this->formatDateTime($date, $occasion['endTime'] ?? null, false);
                if ($startDate === null && $endDate === null) {
                    continue;
                }

                $schedules[] = Schema::schedule()
                    ->startDate($startDate)
                    ->endDate($endDate)
                    ->description(
                        is_string($occasion['description'] ?? null)
                            && $occasion['description'] !== ''
                            ? $occasion['description']
                            : null
                    );
            }
        }

        return $educationEvent->eventSchedule($schedules);
    }

    private function formatDateTime(string $date, mixed $time, bool $dateOnlyWhenTimeMissing): ?string
    {
        if (!is_string($time) || $time === '') {
            if (!$dateOnlyWhenTimeMissing) {
                return null;
            }

            $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            $errors   = DateTimeImmutable::getLastErrors();

            if (
                $dateTime === false
                || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            ) {
                return null;
            }

            return $dateTime->format('Y-m-d');
        }

        $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date . ' ' . $time);
        $errors   = DateTimeImmutable::getLastErrors();

        if (
            $dateTime === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        ) {
            return null;
        }

        return $dateTime->format('Y-m-d H:i:s');
    }
}
