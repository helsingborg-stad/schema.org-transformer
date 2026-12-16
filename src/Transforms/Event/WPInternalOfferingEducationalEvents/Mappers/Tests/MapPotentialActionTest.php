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
            '{
                "acf":{
                    "onlineAttendenceUrl": "https://join.example/",
                    "registrationMethod": "link",
                    "registrationUrl": "https://register.example/"}}',
            Schema::educationEvent()->potentialAction([
                Schema::action()->type('JoinAction')->url('https://join.example/'),
                Schema::action()->type('RegisterAction')->url('https://register.example/')
            ])
        );

        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{
                "acf":{
                    "onlineAttendenceUrl": "https://join.example/",
                    "registrationMethod": "mail",
                    "registrationEmail": "user@example.com"}}',
            Schema::educationEvent()->potentialAction([
                Schema::action()->type('JoinAction')->url('https://join.example/'),
                Schema::action()->type('RegisterAction')->url('mailto:user@example.com')
            ])
        );
    }

    #[TestDox('educationEvent::potentialAction([...]) is mapped to actions from link registration')]
    public function testMapsLinkRegistration(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{
                "acf":{
                    "registrationMethod": "link",
                    "registrationUrl": "https://register.example/",
                    "registrationInfo": "Register with your principal."
                }}',
            Schema::educationEvent()->potentialAction([
                Schema::action()
                    ->type('RegisterAction')
                    ->url('https://register.example/')
                    ->description('Register with your principal.')
            ])
        );
    }

    #[TestDox('educationEvent::potentialAction([...]) is mapped to actions from mail registration')]
    public function testMapsMailRegistration(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{
                "acf":{
                    "registrationMethod": "mail",
                    "registrationEmail": "user@example.com",
                    "registrationLink": "https://IGNORED.register.example/",
                    "registrationInfo": "Register with your principal."
                }}',
            Schema::educationEvent()->potentialAction([
                Schema::action()
                    ->type('RegisterAction')
                    ->url('mailto:user@example.com')
                    ->description('Register with your principal.')
            ])
        );
    }

    #[TestDox('educationEvent::potentialAction([...]) is mapped to actions from registration instructions')]
    public function testMapsRegistrationInfo(): void
    {
        (new TestHelper())->expectMapperToConvertSourceTo(
            new MapPotentialAction(),
            '{
                "acf":{
                    "registrationUrl": "https://register.example/",
                    "registrationInfo": "Register with your principal.",
                    "registrationMethod": "link"
            }}',
            Schema::educationEvent()->potentialAction([
                Schema::action()
                    ->type('RegisterAction')
                    ->url('https://register.example/')
                    ->description('Register with your principal.')
            ])
        );
    }
}
