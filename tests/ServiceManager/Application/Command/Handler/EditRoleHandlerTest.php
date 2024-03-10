<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\EditRoleCommand;
use App\ServiceManager\Application\Command\Handler\EditRoleHandler;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EditRoleHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $serviceRoleMock = $this->createMock(ServiceRole::class);
        $serviceRoleStoreMock = $this->createMock(ServiceRoleStoreInterface::class);

        $serviceRoleStoreMock
            ->method('get')
            ->with(Uuid::fromString('b0f6f605-6164-4ee3-a4fc-afa3c5586507'))
            ->willReturn($serviceRoleMock);

        $serviceRoleMock
            ->expects(self::once())
            ->method('updateFriendlyName')
            ->with(new RoleFriendlyName('Regular user'));

        $serviceRoleMock
            ->expects(self::once())
            ->method('updateApiValue')
            ->with(new RoleApiValue('ROLE_USER'));

        $serviceRoleMock
            ->expects(self::once())
            ->method('updateDescription')
            ->with(new EmptyRoleDescription());

        $serviceRoleMock
            ->expects(self::once())
            ->method('setIsDefault')
            ->with(false);

        $serviceRoleStoreMock
            ->expects(self::once())
            ->method('save')
            ->with($serviceRoleMock);

        $command = new EditRoleCommand(
            Uuid::fromString('b0f6f605-6164-4ee3-a4fc-afa3c5586507'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new EmptyRoleDescription(),
            false
        );
        $sut = new EditRoleHandler($serviceRoleStoreMock);
        $sut($command);
    }
}
