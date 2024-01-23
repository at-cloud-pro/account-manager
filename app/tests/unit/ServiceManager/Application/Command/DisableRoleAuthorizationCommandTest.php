<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\DisableRoleAuthorizationCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class DisableRoleAuthorizationCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new DisableRoleAuthorizationCommand(
            Uuid::fromString('2fb52b32-6b52-4196-a21b-abdebfc67a44')
        );

        self::assertEquals(Uuid::fromString('2fb52b32-6b52-4196-a21b-abdebfc67a44'), $sut->serviceId);
    }
}
