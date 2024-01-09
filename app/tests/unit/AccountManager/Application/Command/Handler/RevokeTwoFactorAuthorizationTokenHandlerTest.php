<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\Handler\RevokeTwoFactorAuthorizationTokenHandler;
use App\AccountManager\Application\Command\RevokeTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Application\Event\UserRevokedTwoFactorAuthorizationEvent;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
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

        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('d99a5d73-adaa-4e45-a038-d6e703bc0ba2'))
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

        $eventDispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcherMock
            ->expects(self::once())
            ->method('dispatch')
            ->with(self::callback(
                fn (UserRevokedTwoFactorAuthorizationEvent $event) => $event->userId->equals(
                    Uuid::fromString('d99a5d73-adaa-4e45-a038-d6e703bc0ba2')
                )
            ))
        ;

        $sut = new RevokeTwoFactorAuthorizationTokenHandler($userStoreMock, $eventDispatcherMock);

        $command = new RevokeTwoFactorAuthorizationTokenCommand(
            Uuid::fromString('a928d03d-a853-4751-b0bd-92eae4a4be08')
        );

        $sut($command);
    }
}
