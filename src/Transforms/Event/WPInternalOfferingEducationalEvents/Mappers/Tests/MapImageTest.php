<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapImage;

#[CoversClass(MapImage::class)]
final class MapImageTest extends TestCase
{
    #[TestDox('educationEvent::image([]) is taken from _embedded.acf:attachment')]
    public function testItWorks(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapImage(),
            '{
                "acf": {
                    "images": [{
                        "url": "https://example.com/image.jpg",
                        "alt": "An example image"
                    }, {
                        "url": "https://example.com/another-image.jpg",
                        "alt": "Another example image"
                    }]
                }
            }',
            Schema::educationEvent()->image([
                Schema::imageObject()
                    ->url('https://example.com/image.jpg')
                    ->caption('An example image')
                    ->description('An example image'),
                Schema::imageObject()
                    ->url('https://example.com/another-image.jpg')
                    ->caption('Another example image')
                    ->description('Another example image')
            ])
        );
    }
}
