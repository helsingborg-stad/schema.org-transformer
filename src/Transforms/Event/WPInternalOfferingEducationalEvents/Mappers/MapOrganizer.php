<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\EducationEvent;

class MapOrganizer extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->organizer(
            array_values(
                array_filter([
                    $this->tryCreateOrganization(
                        array_find(
                            $data['_embedded']['acf:term'] ?? [],
                            static fn ($term) => ($term['taxonomy'] ?? null) === 'organization'
                        )
                    )
                ])
            )
        );
    }

    private function tryCreateOrganization(?array $organizationTaxonomy)
    {
        if (!$organizationTaxonomy) {
            return null;
        }
        $name = $this->assumeString($organizationTaxonomy['name'] ?? null);
        if (!$name) {
            return null;
        }

        return Schema::organization()
            ->name($name)
            ->url($this->assumeString($organizationTaxonomy['link'] ?? null));
    }
}
