<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Application\Command\ChangeLocalizationSettings;

use App\User\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand;
use App\User\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsHandler;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Domain\UserAppLanguage;
use App\User\Domain\UserCountry;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\User\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsHandler
 */
class ChangeLocalizationSettingsHandlerTest extends TestCase
{
    public function testCommandHappyPath(): void
    {
        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('setCountry')
            ->with(UserCountry::US)
        ;
        $userMock
            ->expects(self::once())
            ->method('setAppLanguage')
            ->with(UserAppLanguage::Polish)
        ;

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('4299494f-21fa-428a-81e2-0fa78831c7a6'))
            ->willReturn($userMock)
        ;

        $userStoreMock
            ->expects(self::once())
            ->method('store')
            ->with($userMock)
        ;

        $sut = new ChangeLocalizationSettingsHandler($userStoreMock);

        $command = new ChangeLocalizationSettingsCommand(
            Uuid::fromString('4299494f-21fa-428a-81e2-0fa78831c7a6'),
            UserCountry::US,
            UserAppLanguage::Polish
        );

        $sut($command);
    }
}
