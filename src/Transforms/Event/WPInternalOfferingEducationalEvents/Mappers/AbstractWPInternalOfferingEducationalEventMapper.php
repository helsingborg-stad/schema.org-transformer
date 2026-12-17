<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use SchemaTransformer\Transforms\TransformBase;
use LogicException;
use DateTime;
use DateTimeZone;
use TypeError;
use Exception;

abstract class AbstractWPInternalOfferingEducationalEventMapper implements WPInternalOfferingEducationalEventMapperInterface
{
    public function __construct(private ?TransformBase $transform = null)
    {
    }

    abstract public function map(EducationEvent $educationEvent, array $data): EducationEvent;

    protected function formatId(string | int $value): string
    {
        if ($this->transform === null) {
            throw new LogicException('An identifier mapper requires a transform instance.');
        }

        return $this->transform->formatId($value);
    }

    protected static function assumeBool(mixed $value): bool|null
    {
        return is_bool($value) ? $value : null;
    }

    protected static function assumeString(?string $value): string|null
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    protected static function assumeArray(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    public static function coalesce(...$values): ?string
    {
        foreach ($values as $value) {
            if ($value !== null && !empty($value)) {
                return $value;
            }
        }
        return null;
    }

    public static function tryMapDate(mixed $date): ?string
    {
        return self::tryFormatDate(
            self::tryParseDate($date, 'Y-m-d')?->setTime(0, 0, 0, 0)
            ?? self::tryParseDate($date, 'Ymd')?->setTime(0, 0, 0, 0)
            ?? null
        );
    }

    public static function tryMapDateTime(?string $date, ?string $time): ?string
    {
        if (empty($date)) {
            return null;
        }
        if (empty($time)) {
            return self::tryMapDateTime($date, '00:00');
        }
        return self::tryFormatDate(
            self::tryParseDate($date . ' ' . $time, 'Y-m-d H:i')
            ?? self::tryParseDate($date . ' ' . $time, 'Ymd H:i')
            ?? null
        );
    }

    public static function tryFormatDate(?DateTime $date): string|null
    {
        return $date !== null
            ? $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z')
            : null;

        // return $date !== null ? $date->format("Y-m-d\TH:i:s\Z") : null;
    }

    private static function tryParseDate(mixed /* but string */ $date, string $format): ?DateTime
    {
        try {
            $parsed = DateTime::createFromFormat($format, $date, new DateTimeZone('Europe/Stockholm'));
            if (!$parsed) {
                return null;
            }
            return $parsed;
        } catch (Exception | TypeError $e) {
            return null;
        }
    }

    protected static function isOnDemand(array $data): bool
    {
        return self::assumeString($data['acf']['offeringType']['slug'] ?? null) === 'on-demand';
    }

    protected static function isScheduled(array $data): bool
    {
        return self::assumeString($data['acf']['offeringType']['slug'] ?? null) === 'scheduled';
    }
}
