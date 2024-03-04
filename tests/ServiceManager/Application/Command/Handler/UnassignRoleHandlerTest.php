<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\Handler\UnassignRoleHandler;
use App\ServiceManager\Application\Command\UnassignRoleCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UnassignRoleHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $profileMock = $this->createMock(Profile::class);
        $serviceRoleMock = $this->createMock(ServiceRole::class);

        $profileStoreMock = $this->createMock(ProfileStoreInterface::class);
        $serviceRoleStoreMock = $this->createMock(ServiceRoleStoreInterface::class);

        $serviceRoleStoreMock
            ->method('get')
            ->willReturn($serviceRoleMock)
        ;

        $profileStoreMock
            ->method('get')
            ->willReturn($profileMock)
        ;

        $profileStoreMock
            ->expects(self::once())
            ->method('add')
            ->with($profileMock)
        ;

        $profileMock
            ->expects(self::once())
            ->method('unassignRole')
            ->with($serviceRoleMock)
        ;

        $sut = new UnassignRoleHandler($profileStoreMock, $serviceRoleStoreMock);
        $command = new UnassignRoleCommand(
            Uuid::fromString('b09c1d89-a61d-4da5-bfea-2bca091d2156'),
            Uuid::fromString('7706d83c-61cb-45f0-afef-58df65710d30')
        );

        $sut($command);
    }
}
