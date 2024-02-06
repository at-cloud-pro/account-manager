<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\CreateTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Application\Command\Handler\CreateTwoFactorAuthorizationTokenHandler;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Symfony\Component\Uid\Uuid;

final class CreateTwoFactorAuthorizationTokenHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('configureTwoFactorAuthentication')
            ->with('secret')
        ;

        $totpAuthenticatorMock = $this->createMock(TotpAuthenticatorInterface::class);
        $totpAuthenticatorMock
            ->method('generateSecret')
            ->willReturn('secret')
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

        $sut = new CreateTwoFactorAuthorizationTokenHandler(
            $totpAuthenticatorMock,
            $userStoreMock
        );

        $command = new CreateTwoFactorAuthorizationTokenCommand(
            Uuid::fromString('b4efa0d8-2c31-4ce5-ae8f-f15e84bf6524')
        );

        $sut($command);
    }
}
