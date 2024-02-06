<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use App\AccountManager\Application\Command\Handler\ChangePasswordHandler;
use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\Constraint\IsInstanceOf;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

final class ChangePasswordHandlerTest extends TestCase
{
    public function testPasswordIsChangingCorrectly(): void
    {
        $userMock = $this->createMock(User::class);
        $userMock->changePassword('initial_raw_password');

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('b3a97fbe-bd97-43a5-a265-765554b6f7de'))
            ->willReturn($userMock)
        ;

        $userStoreMock
            ->expects($this->once())
            ->method('store')
            ->with($userMock)
        ;

        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);
        $hasherMock
            ->method('hashPassword')
            ->with($userMock, 'my-brand-new-password')
            ->willReturn('my-new-hashed-password')
        ;

        $eventDispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcherMock
            ->expects(self::once())
            ->method('dispatch')
            ->with(new IsInstanceOf(UserPasswordWasChangedEvent::class))
        ;

        $command = new ChangePasswordCommand(
            Uuid::fromString('b3a97fbe-bd97-43a5-a265-765554b6f7de'),
            'my-brand-new-password'
        );

        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('b3a97fbe-bd97-43a5-a265-765554b6f7de'))
        ;

        $userMock
            ->expects(self::once())
            ->method('changePassword')
            ->with('my-new-hashed-password')
        ;

        $sut = new ChangePasswordHandler($userStoreMock, $hasherMock, $eventDispatcherMock);
        $sut($command);
    }
}
