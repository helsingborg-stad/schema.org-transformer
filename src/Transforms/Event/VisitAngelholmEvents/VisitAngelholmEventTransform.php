<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents;

use Municipio\Schema\Schema;
use SchemaTransformer\Interfaces\AbstractDataTransform;
use SchemaTransformer\Transforms\TransformBase;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapDescription;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEndDate;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventAttendanceMode;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventSchedule;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapEventStatus;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapIdentifier;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapImage;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapIsAccessibleForFree;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapKeywords;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapLocation;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapName;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapOffers;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapOrganizer;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapPhysicalAccessibilityFeatures;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapStartDate;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapTypicalAgeRange;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapUrl;
use SchemaTransformer\Transforms\Event\VisitAngelholmEvents\Mappers\MapXCreatedBy;

/**
 * Events from the Visit Ängelholm events API (GET /wp-json/engelholm-events/v1/events).
 *
 * Each page is { found, out_of, page, per_page, hits: [{ document: Event }] } and
 * pagination follows the Link header, so WordpressPaginator works as is.
 */
class VisitAngelholmEventTransform extends TransformBase implements AbstractDataTransform
{
    public const CREATED_BY = 'municipio://schema.org-transformer/visit-angelholm';

    /**
     * @param callable[] $filters Each takes a source document and returns whether to keep it.
     */
    public function __construct(string $idprefix = '', private array $filters = [])
    {
        parent::__construct($idprefix);
    }

    /**
     * Unwrap the documents of a page. A page without hits ends the read.
     */
    public function preprocessData(array $data): array
    {
        return array_values(array_filter(
            array_map(fn ($hit) => is_array($hit) ? ($hit['document'] ?? null) : null, $data['hits'] ?? []),
            'is_array'
        ));
    }

    public function transform(array $data): array
    {
        $mappers = [
            new MapIdentifier($this),
            new MapName(),
            new MapDescription(),
            new MapIsAccessibleForFree(),
            new MapEventAttendanceMode(),
            new MapStartDate(),
            new MapEndDate(),
            new MapOrganizer(),
            new MapLocation(),
            new MapImage(),
            new MapEventSchedule(),
            new MapOffers(),
            new MapEventStatus(),
            new MapKeywords(),
            new MapPhysicalAccessibilityFeatures(),
            new MapTypicalAgeRange(),
            new MapUrl(),
            new MapXCreatedBy(),
        ];

        // Filtered here rather than in preprocessData: HttpReader stops reading at the
        // first page that preprocesses to nothing.
        $kept = array_filter($data, function (array $item) {
            foreach ($this->filters as $filter) {
                if (!$filter($item)) {
                    return false;
                }
            }
            return true;
        });

        return array_map(
            fn (array $item) => array_reduce(
                $mappers,
                fn ($event, $mapper) => $mapper->map($event, $item),
                Schema::event()
            )->toArray(),
            array_values($kept)
        );
    }
}
