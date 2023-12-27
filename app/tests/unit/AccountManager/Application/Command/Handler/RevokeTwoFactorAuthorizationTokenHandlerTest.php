<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\Handler\RevokeTwoFactorAuthorizationTokenHandler;
use App\AccountManager\Application\Command\RevokeTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RevokeTwoFactorAuthorizationTokenHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('revokeTwoFactorAuthorization')
        ;

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('a928d03d-a853-4751-b0bd-92eae4a4be08'))
            ->willReturn($userMock)
        ;

        $userStoreMock
            ->expects(self::once())
            ->method('store')
            ->with($userMock)
        ;

        $sut = new RevokeTwoFactorAuthorizationTokenHandler($userStoreMock);

        $command = new RevokeTwoFactorAuthorizationTokenCommand(
            Uuid::fromString('a928d03d-a853-4751-b0bd-92eae4a4be08')
        );

        $sut($command);
    }
}
