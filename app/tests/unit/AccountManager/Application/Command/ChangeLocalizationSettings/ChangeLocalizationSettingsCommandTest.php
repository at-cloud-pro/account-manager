<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\ChangeLocalizationSettings;

use App\AccountManager\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand;
use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Domain\UserCountry;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\AccountManager\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand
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
