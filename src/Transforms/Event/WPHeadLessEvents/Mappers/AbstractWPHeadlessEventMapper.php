<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPHeadLessEvents\Mappers;

use Municipio\Schema\Event;
use SchemaTransformer\Transforms\TransformBase;
use SchemaTransformer\Transforms\Event\WPHeadLessEvents\Mappers\WPHeadlessEventMapperInterface;
use SchemaTransformer\Util\DateUtils;
use DateTime;

abstract class AbstractWPHeadlessEventMapper implements WPHeadlessEventMapperInterface
{
    public function __construct(private ?TransformBase $transform = null)
    {
    }

    abstract public function map(Event $event, array $data): Event;

    protected function formatId(string | int $value): string
    {
        return $this->transform->formatId($value);
    }

    protected static function htmlDecode(?string $value): string
    {
        return html_entity_decode($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    protected static function mapDate(?string $date): ?string
    {
        return DateUtils::mapDate($date, 'Europe/Stockholm');
    }

    protected static function formatDate(?DateTime $date): string|null
    {
        return $date ? DateUtils::format($date) : null;
    }
}
