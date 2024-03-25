<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\CreateRoleCommand;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CreateRoleCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new CreateRoleCommand(
            Uuid::fromString('463715e9-8b77-4b21-914e-3a2b4aca1f6d'),
            Uuid::fromString('33e8f2de-ab86-4bb1-a308-2b62897035b2'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            false
        );

        self::assertEquals(Uuid::fromString('463715e9-8b77-4b21-914e-3a2b4aca1f6d'), $sut->roleId);
        self::assertEquals(Uuid::fromString('33e8f2de-ab86-4bb1-a308-2b62897035b2'), $sut->serviceId);
        self::assertEquals(new RoleFriendlyName('Regular user'), $sut->friendlyName);
        self::assertEquals(new RoleApiValue('ROLE_USER'), $sut->apiValue);
        self::assertEquals(new RoleDescription('Lorem ipsum dolor sit amet'), $sut->description);
        self::assertFalse($sut->isDefault);
    }
}
