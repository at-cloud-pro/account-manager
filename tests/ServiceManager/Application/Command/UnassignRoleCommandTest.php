<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\UnassignRoleCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UnassignRoleCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new UnassignRoleCommand(
            Uuid::fromString('b09c1d89-a61d-4da5-bfea-2bca091d2156'),
            Uuid::fromString('7706d83c-61cb-45f0-afef-58df65710d30')
        );

        self::assertEquals(Uuid::fromString('b09c1d89-a61d-4da5-bfea-2bca091d2156'), $sut->roleId);
        self::assertEquals(Uuid::fromString('7706d83c-61cb-45f0-afef-58df65710d30'), $sut->profileId);
    }
}
