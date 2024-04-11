<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ForceUserPasswordChangeCommand;
use App\AccountManager\Application\Command\Handler\ForceUserPasswordChangeHandler;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ForceUserPasswordChangeHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userMock = $this->createMock(User::class);

        $userStoreMock
            ->expects(self::once())
            ->method('get')
            ->with(Uuid::fromString('60173a37-87ef-4b60-9764-886e402ba7f3'))
            ->willReturn($userMock);

        $userStoreMock
            ->expects(self::once())
            ->method('store')
            ->with($userMock);

        $userMock
            ->expects(self::once())
            ->method('forcePasswordChange');

        $userMock
            ->expects(self::once())
            ->method('invalidateAllTrustedDevices');

        $command = new ForceUserPasswordChangeCommand(Uuid::fromString('60173a37-87ef-4b60-9764-886e402ba7f3'));
        $handler = new ForceUserPasswordChangeHandler($userStoreMock);
        $handler($command);
    }
}
