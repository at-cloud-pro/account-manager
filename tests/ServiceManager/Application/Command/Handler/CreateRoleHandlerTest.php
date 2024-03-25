<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\CreateRoleCommand;
use App\ServiceManager\Application\Command\Handler\CreateRoleHandler;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CreateRoleHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $serviceMock = $this->createMock(Service::class);
        $serviceStoreMock = $this->createMock(ServiceStoreInterface::class);

        $serviceStoreMock
            ->method('get')
            ->with(Uuid::fromString('b02f6a0a-cc70-4211-bd76-18f5de953dae'))
            ->willReturn($serviceMock);

        $serviceMock
            ->expects(self::once())
            ->method('assignRole')
            ->with(
                Uuid::fromString('c6cc0b16-5d12-442d-95db-b0bea5b7ab36'),
                new RoleFriendlyName('Regular user'),
                new RoleApiValue('ROLE_USER'),
                new EmptyRoleDescription(),
                false
            );

        $serviceStoreMock
            ->method('save')
            ->with($serviceMock);

        $command = new CreateRoleCommand(
            Uuid::fromString('c6cc0b16-5d12-442d-95db-b0bea5b7ab36'),
            Uuid::fromString('b02f6a0a-cc70-4211-bd76-18f5de953dae'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new EmptyRoleDescription(),
            false
        );
        $sut = new CreateRoleHandler($serviceStoreMock);
        $sut($command);
    }
}
