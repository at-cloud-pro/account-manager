<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Application\Command\ChangeLocalizationSettings;

use App\User\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand;
use App\User\Domain\UserAppLanguage;
use App\User\Domain\UserCountry;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\User\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand
 */
final class ChangeLocalizationSettingsCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new ChangeLocalizationSettingsCommand(
            Uuid::fromString('c99733f3-ddf8-4301-bebb-8114fadea95a'),
            UserCountry::US,
            UserAppLanguage::Polish
        );

        $this->assertEquals(Uuid::fromString('c99733f3-ddf8-4301-bebb-8114fadea95a'), $command->accountId);
        $this->assertEquals(UserCountry::US, $command->country);
        $this->assertEquals(UserAppLanguage::Polish, $command->appLanguage);
    }
}
