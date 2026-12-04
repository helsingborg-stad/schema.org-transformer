<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\Event;

class MapKeywords extends AbstractTixDataMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        // Collect all Categories and Tags from every Date
        // and extract them as keywords for the event
        $allKeywords      = array_reduce(
            $data['Dates'] ?? [],
            static fn ($collected, $date) => $collected . ', ' . ($date['Categories'] ?? '') . ', ' . ($date['Tags'] ?? ''),
            ''
        );
        $uniqueKeywords   = array_unique(
            array_filter(
                array_map('trim', explode(',', $allKeywords))
            )
        );
        $filteredKeywords = array_values(
            array_filter(
                $uniqueKeywords,
                static fn ($keyword) => strcasecmp($keyword, $data['Organisation'] ?? '') !== 0
            )
        );


        return $event->keywords(
            array_map(
                static fn ($keyword) => Schema::definedTerm()
                    ->name($keyword)
                    ->inDefinedTermSet(
                        Schema::definedTermSet()->name('keywords')
                    ),
                $filteredKeywords
            )
        );
    }
}
