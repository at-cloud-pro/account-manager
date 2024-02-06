<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ConfirmTwoFactorAuthorizationSetupCommand;
use App\AccountManager\Application\Command\Handler\ConfirmTwoFactorAuthorizationSetupHandler;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ConfirmTwoFactorAuthorizationSetupHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('confirmTwoFactorAuthenticationSetupSuccess')
        ;

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('b4efa0d8-2c31-4ce5-ae8f-f15e84bf6524'))
            ->willReturn($userMock)
        ;

        $userStoreMock
            ->expects(self::once())
            ->method('store')
            ->with($userMock)
        ;

        $sut = new ConfirmTwoFactorAuthorizationSetupHandler($userStoreMock);

        $command = new ConfirmTwoFactorAuthorizationSetupCommand(
            Uuid::fromString('b4efa0d8-2c31-4ce5-ae8f-f15e84bf6524')
        );

        $sut($command);
    }
}
