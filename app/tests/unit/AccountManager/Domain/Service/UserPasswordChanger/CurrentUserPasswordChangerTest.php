<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Domain\Service\UserPasswordChanger;

use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Service\UserFactory\UserRegistrationSource;
use App\AccountManager\Domain\Service\UserPasswordChanger\PasswordChanger;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use PHPUnit\Framework\Constraint\IsInstanceOf;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\AccountManager\Domain\Service\UserPasswordChanger\PasswordChanger
 */
final class CurrentUserPasswordChangerTest extends TestCase
{
    public function testPasswordIsChangingCorrectly(): void
    {
        $userMock = new User(
            Uuid::fromString('00000000-0000-0001-0000-000000000000'),
            'Test User',
            'test.user@example.com',
            [],
            UserRegistrationSource::FromAppFixtures
        );
        $userMock->changePassword('initial_raw_password');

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

        $eventDispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcherMock
            ->expects(self::once())
            ->method('dispatch')
            ->with(new IsInstanceOf(UserPasswordWasChangedEvent::class))
        ;

        $sut = new PasswordChanger($securityMock, $hasherMock, $userRepositoryMock, $eventDispatcherMock);
        $sut->changePassword('my-brand-new-password');

        self::assertSame('my-new-hashed-password', $userMock->getPassword());
        self::assertInstanceOf(\DateTimeImmutable::class, $userMock->getPasswordLastChange());
    }
}
