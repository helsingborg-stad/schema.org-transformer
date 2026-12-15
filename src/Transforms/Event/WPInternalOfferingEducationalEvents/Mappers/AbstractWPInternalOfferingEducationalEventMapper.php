<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use SchemaTransformer\Transforms\TransformBase;
use LogicException;
use DateTime;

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

    protected static function formatDate(?DateTime $date): string|null
    {
        return $date !== null ? $date->format("Y-m-d\TH:i:s") : null;
    }
}
