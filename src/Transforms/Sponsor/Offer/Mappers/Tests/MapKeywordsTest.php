<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Sponsor\Offer\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Sponsor\Offer\Mappers\MapKeywords;

#[CoversClass(MapKeywords::class)]
final class MapKeywordsTest extends TestCase
{
    /** Maps offering resources and activities to defined terms in source order. */
    public function testMapsResourcesAndActivities(): void
    {
        $result = (new MapKeywords())->map(Schema::SponsorOffer(), TestHelper::fixture('offering.data.json'))->toArray();

        self::assertSame(
            ['stöd och hjälp', 'pengar', 'mat- och dryck', 'logistik', 'övrigt', 'cykling', 'e-sport'],
            array_column($result['keywords'], 'name')
        );
        self::assertSame('resource', $result['keywords'][0]['inDefinedTermSet']['name']);
        self::assertSame('activity', $result['keywords'][5]['inDefinedTermSet']['name']);
    }

    /** Maps activities when there are no resources. */
    public function testMapsActivitiesWithoutResources(): void
    {
        $data                     = TestHelper::fixture('offering.data.json');
        $data['acf']['resources'] = [];

        $result = (new MapKeywords())->map(Schema::SponsorOffer(), $data)->toArray();

        self::assertSame(['cykling', 'e-sport'], array_column($result['keywords'], 'name'));
    }

    /** Maps empty resources and activities to an empty keyword list. */
    public function testMapsEmptyResourcesAndActivities(): void
    {
        $data                      = TestHelper::fixture('offering.data.json');
        $data['acf']['resources']  = [];
        $data['acf']['activities'] = [];

        $result = (new MapKeywords())->map(Schema::SponsorOffer(), $data)->toArray();

        self::assertSame([], $result['keywords'] ?? []);
    }

    /** Leaves the offer unchanged when the resources and activities fields are false. */
    public function testSkipsFalseResourcesField(): void
    {
        $data                      = TestHelper::fixture('offering.data.json');
        $data['acf']['resources']  = false;
        $data['acf']['activities'] = false;

        $result = (new MapKeywords())->map(Schema::SponsorOffer(), $data)->toArray();

        self::assertArrayNotHasKey('keywords', $result);
    }
}
