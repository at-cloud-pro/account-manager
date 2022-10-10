<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\UserPasswordUpdater;

use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\User\Domain\Events\UserPasswordChanged;
use App\User\Domain\Service\UserPasswordChanger\CurrentUserPasswordChanger;
use App\User\Infrastructure\Doctrine\Entity\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\User\Domain\Service\UserPasswordChanger\CurrentUserPasswordChanger
 */
final class CurrentUserPasswordChangerTest extends TestCase
{
    public function testPasswordIsChangingCorrectly(): void
    {
        $userMock = new User();
        $userMock->setId(Uuid::fromString('00000000-0000-0001-0000-000000000000'));
        $userMock->changePassword('initial_raw_password', new \DateTimeImmutable('2022-01-01 12:00'));

        $securityMock = $this->createMock(Security::class);
        $securityMock
            ->expects($this->once())
            ->method('getUser')
            ->willReturn($userMock)
        ;

        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);
        $hasherMock
            ->expects($this->once())
            ->method('hashPassword')
            ->with($userMock, 'my-brand-new-password')
            ->willReturn('my-new-hashed-password')
        ;

        $userRepositoryMock = $this->createMock(UserRepository::class);
        $userRepositoryMock
            ->method('add')
            ->with($userMock)
        ;

        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $dateTimeFactoryMock
            ->method('now')
            ->willReturn(new \DateTimeImmutable('2022-01-01 12:00'))
        ;

        $desiredEvent = new UserPasswordChanged(
            Uuid::fromString('00000000-0000-0001-0000-000000000000'),
            new \DateTimeImmutable('2022-01-01 12:00')
        );

        $eventDispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcherMock
            ->expects(self::once())
            ->method('dispatch')
            ->with($desiredEvent)
        ;

        $sut = new CurrentUserPasswordChanger($securityMock, $hasherMock, $userRepositoryMock, $eventDispatcherMock, $dateTimeFactoryMock);
        $sut->changePassword('my-brand-new-password');

        self::assertSame('my-new-hashed-password', $userMock->getPassword());
        self::assertEquals(new \DateTimeImmutable('2022-01-01 12:00'), $userMock->getPasswordLastChange());
    }
}
