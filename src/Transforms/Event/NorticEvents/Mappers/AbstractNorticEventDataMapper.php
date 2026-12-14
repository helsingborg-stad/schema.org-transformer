<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\NorticEvents\Mappers;

use Municipio\Schema\Event;
use SchemaTransformer\Transforms\TransformBase;

abstract class AbstractNorticEventDataMapper implements NorticEventDataMapperInterface
{
    public function __construct(private ?TransformBase $transform = null)
    {
    }

    abstract public function map(Event $event, array $data): Event;

    protected function formatId(string | int $value): string
    {
        return $this->transform->formatId($value);
    }

    protected static function getShows(array $data): array
    {
        return array_values(array_filter($data['shows'] ?? [], 'is_array'));
    }

    protected static function getShowEndDate(array $show): ?string
    {
        $startDate = $show['startDate'] ?? null;
        $duration  = $show['playTimeInMinutes'] ?? null;

        if (!is_string($startDate) || !is_numeric($duration) || (int) $duration <= 0) {
            return null;
        }

        $start = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $startDate);
        if ($start === false) {
            return null;
        }

        return $start->modify('+' . (int) $duration . ' minutes')->format('Y-m-d H:i');
    }
}
