<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;

interface VisitAngelholmEventMapperInterface
{
    public function map(Event $event, array $data): Event;
}
