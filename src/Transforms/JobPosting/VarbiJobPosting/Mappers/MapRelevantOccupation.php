<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\JobPosting\VarbiJobPosting\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\JobPosting;

class MapRelevantOccupation extends AbstractVarbiJobPostingMapper
{
    public function __construct()
    {
        parent::__construct();
    }

    public function map(JobPosting $jobPosting, array $data): JobPosting
    {
        $taxonomy = $data['data']['relationships']['taxonomy']['data'] ?? null;
        if ($taxonomy) {
            $matchingTaxonomy       = array_values(
                array_filter(
                    $data['included'] ?? [],
                    fn($item) => $item['id'] === $taxonomy['id'] && $item['type'] === $taxonomy['type']
                )
            )[0] ?? null;
            $relevantOccupationName = $matchingTaxonomy['attributes']['name'] ?? null;
            $jobPosting->relevantOccupation(
                empty($relevantOccupationName) ? [] : [Schema::occupation()->name($relevantOccupationName)]
            );
        }
        return $jobPosting;
    }
}
