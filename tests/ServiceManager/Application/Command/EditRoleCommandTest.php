<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\EditRoleCommand;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EditRoleCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new EditRoleCommand(
            Uuid::fromString('01608776-b722-434c-8267-5f15b63a8d58'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            false
        );

        self::assertEquals(Uuid::fromString('01608776-b722-434c-8267-5f15b63a8d58'), $sut->roleId);
        self::assertEquals(new RoleFriendlyName('Regular user'), $sut->friendlyName);
        self::assertEquals(new RoleApiValue('ROLE_USER'), $sut->apiValue);
        self::assertEquals(new RoleDescription('Lorem ipsum dolor sit amet'), $sut->description);
        self::assertFalse($sut->isDefault);
    }
}
