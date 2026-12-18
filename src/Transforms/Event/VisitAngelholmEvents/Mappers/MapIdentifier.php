<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use SchemaTransformer\Transforms\TransformBase;

class MapIdentifier extends AbstractVisitAngelholmEventMapper
{
    public function __construct(private TransformBase $transform)
    {
        parent::__construct($transform);
    }

    public function map(Event $event, array $data): Event
    {
        return $event
                ->identifier(
                    empty($data['identifier'])
                    ? null
                    : $this->formatId((string)$data['identifier'])
                );
    }
}
