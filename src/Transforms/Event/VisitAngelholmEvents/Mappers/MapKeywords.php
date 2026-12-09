<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers;

use Municipio\Schema\Event;
use Municipio\Schema\Schema;

class MapKeywords extends AbstractVisitAngelholmEventMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->keywords(
            array_values(
                array_filter(
                    array_map(
                        fn ($term) => $this->tryMapDefinedTerm($term['name'] ?? null, $term['inDefinedTermSet']['name'] ?? null),
                        $data['keywords'] ?? []
                    )
                )
            )
        );
    }

    private function tryMapDefinedTerm(?string $name, ?string $termSet): ?\Municipio\Schema\DefinedTerm
    {
        if (empty($name)) {
            return null;
        }
        if (empty($termSet)) {
            return null;
        }
        return Schema::definedTerm()
            ->name($name)
            ->inDefinedTermSet(Schema::definedTermSet()->name($termSet));
    }
}
