<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ForgetTrustedDevicesCommand;
use App\AccountManager\Application\Command\Handler\ForgetTrustedDevicesHandler;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ForgetTrustedDevicesHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userStoreMock = $this->createMock(UserStoreInterface::class);

        $userMock = $this->createMock(User::class);

        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('ae858fe6-1391-47fe-bc63-3f70385b2211'))
            ->willReturn($userMock);

        $userMock
            ->expects(self::once())
            ->method('invalidateAllTrustedDevices');

        $userStoreMock->expects(self::once())
            ->method('store')
            ->with($userMock);

        $command = new ForgetTrustedDevicesCommand(Uuid::fromString('ae858fe6-1391-47fe-bc63-3f70385b2211'));
        $handler = new ForgetTrustedDevicesHandler($userStoreMock);
        $handler($command);
    }
}
