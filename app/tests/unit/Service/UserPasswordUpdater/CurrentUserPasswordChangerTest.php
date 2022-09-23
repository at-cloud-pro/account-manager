<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\UserPasswordUpdater;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\UserPasswordChanger\CurrentUserPasswordChanger;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Security;

/**
 * @internal
 *
 * @covers \App\Service\UserPasswordChanger\CurrentUserPasswordChanger
 */
final class CurrentUserPasswordChangerTest extends TestCase
{
    public function testPasswordIsChangingCorrectly(): void
    {
        $userMock = new User();
        $userMock->setPassword('initial_raw_password');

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
            ->expects($this->once())
            ->method('add')
            ->with($userMock)
        ;

        $sut = new CurrentUserPasswordChanger($securityMock, $hasherMock, $userRepositoryMock);
        $sut->changePassword('my-brand-new-password');

        self::assertSame('my-new-hashed-password', $userMock->getPassword());
    }
}
