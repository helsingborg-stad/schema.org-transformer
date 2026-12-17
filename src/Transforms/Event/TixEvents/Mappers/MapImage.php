<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\Event;

class MapImage extends AbstractTixDataMapper
{
    public function __construct()
    {
        parent::__construct();
    }
    public function map(Event $event, array $data): Event
    {
        return $event->image(
            array_map(
                fn ($path) => Schema::imageObject()
                        ->url($this->appendCacheKeyToPath($path, $data['ImageCacheKey'] ?? null))
                        ->name($data['SubTitle'] ?? null)
                        ->caption($data['SubTitle'] ?? null)
                        ->description($data['SubTitle'] ?? null),
                array_filter(
                    [($data['HasFeaturedImage'] ?? null) ? $data['FeaturedImagePath'] ?? null : null]
                )
            )
        );
    }

    private function appendCacheKeyToPath(string $path, ?int $cacheKey): string
    {
        if ($cacheKey === null) {
            return $path;
        }
        $separator = str_contains($path, '?') ? '&' : '?';
        return $path . $separator . 'cacheKey=' . $cacheKey;
    }
}
