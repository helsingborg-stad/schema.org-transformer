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
                "_embedded": {
                    "acf:attachment": [{
                        "media_type": "image",
                        "source_url": "https://example.com/image.jpg",
                        "alt_text": "An example image"
                    }, {
                        "media_type": "document",
                        "source_url": "https://example.com/document.pdf",
                        "alt_text": "An example document"
                    }, {
                        "media_type": "image",
                        "source_url": "https://example.com/another-image.jpg",
                        "alt_text": "Another example image"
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
