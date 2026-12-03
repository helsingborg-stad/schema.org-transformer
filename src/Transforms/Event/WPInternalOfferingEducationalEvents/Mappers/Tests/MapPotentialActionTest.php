<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\Tests;

use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers\MapPotentialAction;

#[CoversClass(MapPotentialAction::class)]
final class MapPotentialActionTest extends TestCase
{
    #[TestDox('educationEvent::potentialAction([...]) is mapped to actions from online attendance and registration URLs')]
    public function testMapsActions(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{"acf":{"onlineAttendenceUrl":"https://join.example/","registrationUrl":"https://register.example/"}}',
            Schema::educationEvent()->potentialAction([
                Schema::action()->type('JoinAction')->url('https://join.example/'),
                Schema::action()->type('RegisterAction')->url('https://register.example/')
            ])
        );
    }

    #[TestDox('educationEvent::potentialAction([...]) is mapped to actions from registration instructions')]
    public function testMapsRegistrationInfo(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{"acf":{"registrationUrl":"https://register.example/","registrationInfo":"Register with your principal."}}',
            Schema::educationEvent()->potentialAction([
                Schema::action()
                    ->type('RegisterAction')
                    ->url('https://register.example/')
                    ->description('Register with your principal.')
            ])
        );
    }
}
