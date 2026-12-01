<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Sponsor\Offer\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Sponsor\Offer\Mappers\MapOfferedBy;

#[CoversClass(MapOfferedBy::class)]
final class MapOfferedByTest extends TestCase
{
    /** Maps the offering organization and its contact. */
    public function testMapsOfferedByOrganization(): void
    {
        $result = (new MapOfferedBy())->map(Schema::SponsorOffer()->setProperty('@id', 'https://example.invalid/?p=42'), TestHelper::fixture('offering.data.json'))->toArray();

        self::assertSame('Exempelföreningen', $result['offeredBy']['name']);
        self::assertSame('https://example.invalid', $result['offeredBy']['url']);
        self::assertSame('kontakt@example.invalid', $result['offeredBy']['contactPoint']['email']);
        self::assertSame(['email'], $result['offeredBy']['contactPoint']['sponsor:preferredContactMethod']);
        self::assertArrayNotHasKey('keywords', $result['offeredBy']);
    }

    /** Omits the preferred contact method when none is selected. */
    public function testOmitsEmptyContactMethod(): void
    {
        $data                          = TestHelper::fixture('offering.data.json');
        $data['acf']['contact_method'] = [];

        $result = (new MapOfferedBy())->map(Schema::SponsorOffer()->setProperty('@id', 'https://example.invalid/?p=42'), $data)->toArray();

        self::assertArrayNotHasKey('sponsor:preferredContactMethod', $result['offeredBy']['contactPoint']);
    }

    /** Leaves the offer unchanged when ACF data is absent. */
    public function testSkipsOfferedByWithoutAcf(): void
    {
        $result = (new MapOfferedBy())->map(Schema::SponsorOffer(), ['id' => 42])->toArray();

        self::assertArrayNotHasKey('offeredBy', $result);
    }
}
