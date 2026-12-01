<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Sponsor\Offer\Mappers;

use Municipio\Schema\SponsorOffer;
use SchemaTransformer\Transforms\Sponsor\Offer\AbstractMapper;
use SchemaTransformer\Transforms\Sponsor\MapTerms;

class MapKeywords extends AbstractMapper
{
    public function map(SponsorOffer $listing, array $data): SponsorOffer
    {
        $keywords = array_merge(
            MapTerms::fromRows($data['acf']['resources'] ?? [], 'resource') ?? [],
            MapTerms::fromRows($data['acf']['activities'] ?? [], 'activity') ?? [],
        );

        return $listing->keywords($keywords ?: null);
    }
}
