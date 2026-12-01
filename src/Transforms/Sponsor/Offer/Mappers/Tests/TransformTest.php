<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Sponsor\Offer\Mappers\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Sponsor\Offer\Transform;

#[CoversClass(Transform::class)]
final class TransformTest extends TestCase
{
    public function testPreservesTopLevelFieldsWhenAcfIsMissing(): void
    {
        $result = (new Transform())->transform([
            ['guid' => ['rendered' => 'https://example.invalid/?p=42'], 'title' => ['rendered' => 'Offer without ACF']],
        ])[0];

        self::assertSame('https://example.invalid/?p=42', $result['@id']);
        self::assertSame('Offer without ACF', $result['name']);
    }

    public function testMapsWebsiteAndAllowsMissingResources(): void
    {
        $result = (new Transform())->transform([
            [
                'guid'  => ['rendered' => 'https://example.invalid/?p=42'],
                'title' => ['rendered' => 'Offer'],
                'acf'   => [
                    'organization_website' => 'https://example.invalid',
                    'resources'            => false,
                    'activities'           => false,
                ],
            ],
        ])[0];

        self::assertSame('https://example.invalid', $result['offeredBy']['url']);
        self::assertSame([], $result['keywords'] ?? []);
    }

    public function testSerializesLocationActivitiesAndContactMethod(): void
    {
        $result = (new Transform())->transform([TestHelper::fixture('offering.data.json')])[0];

        self::assertSame('Exempelvägen 1, 123 45 Exempelstad, Sverige', $result['sponsor:supportLocation']);
        self::assertArrayNotHasKey('supportLocation', $result);
        self::assertContains('cykling', array_column($result['keywords'], 'name'));
        self::assertSame(['email'], $result['offeredBy']['contactPoint']['sponsor:preferredContactMethod']);
    }
}
