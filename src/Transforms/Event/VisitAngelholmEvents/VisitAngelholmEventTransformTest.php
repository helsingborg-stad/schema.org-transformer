<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\VisitAngelholmEvents;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

#[CoversClass(VisitAngelholmEventTransform::class)]
final class VisitAngelholmEventTransformTest extends TestCase
{
    #[TestDox('preprocessData unwraps the documents of a page, and gives nothing for an empty page')]
    public function testPreprocessData(): void
    {
        $transform = new VisitAngelholmEventTransform();

        $this->assertSame(
            [['identifier' => 'AHLM-1'], ['identifier' => 'AHLM-2']],
            $transform->preprocessData([
                'found' => 2,
                'hits'  => [['document' => ['identifier' => 'AHLM-1']], ['document' => ['identifier' => 'AHLM-2']], ['nope']],
            ])
        );
        $this->assertSame([], $transform->preprocessData(['found' => 2, 'page' => 2, 'hits' => []]));
        $this->assertSame([], $transform->preprocessData([]));
    }

    #[TestDox('events that fail a filter are skipped')]
    public function testFilters(): void
    {
        $data = [
            ['identifier' => 'AHLM-1', 'x-source' => 'internal'],
            ['identifier' => 'L2074192', 'x-source' => 'hbg_api'],
            ['identifier' => 'AHLM-3', 'name' => 'Inställt'],
        ];

        $this->assertSame(
            ['AHLM-1', 'L2074192', 'AHLM-3'],
            array_column((new VisitAngelholmEventTransform())->transform($data), '@id')
        );
        $this->assertSame(
            ['AHLM-1'],
            array_column((new VisitAngelholmEventTransform('', [
                fn ($item) => ($item['x-source'] ?? 'internal') === 'internal',
                fn ($item) => ($item['name'] ?? '') !== 'Inställt',
            ]))->transform($data), '@id')
        );
    }

    #[TestDox('it doesn\'t break when a lot is missing')]
    public function testAlmostNoSourceData(): void
    {
        $expectedEvent = Schema::event()
            ->identifier('AHLM-123')
            ->description([])
            ->isAccessibleForFree(true)
            ->eventAttendanceMode(Schema::eventAttendanceModeEnumeration()::OfflineEventAttendanceMode)
            ->organizer([])
            ->location([])
            ->image([])
            ->eventSchedule([])
            ->offers([])
            ->eventStatus(Schema::eventStatusType()::EventScheduled)
            ->keywords([])
            ->physicalAccessibilityFeatures([])
            ->setProperty('x-created-by', VisitAngelholmEventTransform::CREATED_BY);

        $this->assertEquals(
            $expectedEvent->toArray(),
            (new VisitAngelholmEventTransform())->transform([['identifier' => 'AHLM-123']])[0]
        );
    }

    #[TestDox('a full document from the events API keeps its schema.org fields and drops our own x- fields')]
    public function testFullDocument(): void
    {
        $page      = json_decode((string) file_get_contents(__DIR__ . '/../../../../tests/fixtures/visit-angelholm-events-page.json'), true);
        $transform = new VisitAngelholmEventTransform();
        $event     = $transform->transform($transform->preprocessData($page))[0];

        $this->assertSame('AHLM-1234', $event['@id']);
        $this->assertSame('Julkonsert i kyrkan', $event['name']);
        $this->assertSame('2026-12-13T17:00:00.000Z', $event['startDate']);
        $this->assertSame('2026-12-13T17:00:00.000Z', $event['eventSchedule'][0]['startDate']);
        $this->assertSame(150, $event['offers'][0]['priceSpecification']['price']);
        $this->assertSame('Ängelholms församling', $event['organizer'][0]['name']);
        $this->assertSame('https://visit.example/evenemang/julkonsert-i-kyrkan/', $event['url']);
        $this->assertSame(VisitAngelholmEventTransform::CREATED_BY, $event['x-created-by']);
        $this->assertArrayNotHasKey('id', $event);
        $this->assertSame([], array_values(array_filter(
            array_keys($event),
            fn ($key) => str_starts_with($key, 'x-') && $key !== 'x-created-by'
        )));
    }
}
