<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use DateTime;
use SchemaTransformer\Util\DateUtils;
use SchemaTransformer\Transforms\TransformBase;

abstract class AbstractVisitAngelholmEventMapper implements VisitAngelholmEventMapperInterface
{
    public function __construct(private ?TransformBase $transform = null)
    {
    }

    abstract public function map(Event $event, array $data): Event;

    protected function formatId(string | int $value): string
    {
        return $this->transform->formatId($value);
    }

    public static function mapDate(mixed $date): ?string
    {
        return DateUtils::mapDate($date);
    }
}
