<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Domain\Service\EmailVerification\EmailVerifier;
use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * @covers \App\AccountManager\Domain\Service\EmailVerification\EmailVerifier
 *
 * @internal
 */
final class EmailVerifierTest extends TestCase
{
    public function testBehaviorWhenCodeIsWrong(): void
    {
        $confirmEmailCodeRepositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $userRepositoryMock = $this->createMock(UserRepository::class);
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $tokenStorageMock = $this->createMock(TokenStorageInterface::class);

        $userMock = $this->createMock(User::class);

        $confirmEmailCodeRepositoryMock
            ->method('findOneBy')
            ->willReturn(null)
        ;

        $sut = new EmailVerifier(
            $confirmEmailCodeRepositoryMock,
            $userRepositoryMock,
            $dateTimeFactoryMock,
            $tokenStorageMock
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Code is not correct or already used.');

        $sut->markCodeCorrect($userMock, '123456');
    }

    public function testBehaviorIfCodeIsCorrect(): void
    {
        $confirmEmailCodeRepositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $userRepositoryMock = $this->createMock(UserRepository::class);
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $tokenStorageMock = $this->createMock(TokenStorageInterface::class);
        $userMock = $this->createMock(User::class);

        $time = new \DateTimeImmutable('2022-01-01 12:00');

        $userMock
            ->expects(self::once())
            ->method('confirmEmailAddress')
        ;

        $userRepositoryMock
            ->expects(self::once())
            ->method('add')
            ->with($userMock, true)
        ;

        $confirmEmailCodeMock = $this->createMock(ConfirmEmailCode::class);
        $confirmEmailCodeMock
            ->expects(self::once())
            ->method('markUsed')
            ->with($time)
        ;

        $confirmEmailCodeRepositoryMock
            ->method('findOneBy')
            ->willReturn($confirmEmailCodeMock)
        ;

        $dateTimeFactoryMock
            ->method('now')
            ->willReturn($time)
        ;

        $userMock
            ->method('getRoles')
            ->willReturn(['ROLE_USER', 'ROLE_ADMIN', 'ROLE_EMAIL_VERIFIED'])
        ;

        $expectedPassport = new UsernamePasswordToken($userMock, 'gui', ['ROLE_USER', 'ROLE_ADMIN', 'ROLE_EMAIL_VERIFIED']);

        $tokenStorageMock
            ->expects(self::once())
            ->method('setToken')
            ->with($expectedPassport)
        ;

        $sut = new EmailVerifier(
            $confirmEmailCodeRepositoryMock,
            $userRepositoryMock,
            $dateTimeFactoryMock,
            $tokenStorageMock
        );

        $sut->markCodeCorrect($userMock, '123456');
    }
}
