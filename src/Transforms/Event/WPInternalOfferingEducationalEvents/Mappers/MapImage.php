<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\EducationEvent;
use Municipio\Schema\ImageObject;

class MapImage extends AbstractWPInternalOfferingEducationalEventMapper
{
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->image(
            array_values(
                array_filter(
                    array_map(
                        fn($item) => self::tryMapImage($item),
                        self::assumeArray($data['_embedded']['acf:attachment'] ?? [])
                    )
                )
            )
        );
    }

    public static function tryMapImage(array $item): ?ImageObject
    {
        if (empty($item) || !is_array($item)) {
            return null;
        }
        if (self::assumeString($item['media_type'] ?? null) !== 'image') {
            return null;
        }
        if (empty($item['source_url'] ?? null)) {
            return null;
        }
        return Schema::imageObject()
            ->url(self::assumeString($item['source_url'] ?? null))
            ->caption($item['alt_text'] ?? null)
            ->description($item['alt_text'] ?? null);
    }
}
