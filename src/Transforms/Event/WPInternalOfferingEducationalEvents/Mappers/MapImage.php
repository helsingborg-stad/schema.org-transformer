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
                        self::assumeArray($data['acf']['images'] ?? [])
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
        $url = self::assumeString($item['url'] ?? null);
        if (empty($url)) {
            return null;
        }
        $alt = self::assumeString($item['alt'] ?? null);
        return Schema::imageObject()
            ->url($url)
            ->caption($alt)
            ->description($alt);
    }
}
