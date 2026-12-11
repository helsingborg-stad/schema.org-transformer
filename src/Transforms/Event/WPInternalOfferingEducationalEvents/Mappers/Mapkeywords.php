<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;
use Municipio\Schema\DefinedTerm;

class MapKeywords extends AbstractWPInternalOfferingEducationalEventMapper
{
    private static array $ignoredTaxonomies = [
        'organization' => true,
        // 'accessibility' => true
    ];

    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->keywords(
            array_values(
                array_filter(
                    array_map(
                        static fn ($term) => self::tryCreateTerm($term),
                        self::assumeArray($data['_embedded']['acf:term'] ?? [])
                    )
                )
            )
        );
    }

    public static function tryCreateTerm(array $term): ?DefinedTerm
    {
        $name = self::assumeString($term['name'] ?? '');

        if (empty($name)) {
            return null;
        }
        if (isset(self::$ignoredTaxonomies[$term['taxonomy'] ?? ''])) {
            return null;
        }

        return Schema::definedTerm()
            ->name($name)
            ->inDefinedTermSet(Schema::definedTermSet()->name(self::assumeString($term['taxonomy'])));
    }
}
