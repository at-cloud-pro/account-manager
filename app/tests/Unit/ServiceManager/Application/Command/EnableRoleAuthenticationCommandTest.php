<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\EnableRoleAuthorizationCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EnableRoleAuthenticationCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new EnableRoleAuthorizationCommand(
            Uuid::fromString('b9e93325-b2fb-449f-b3da-23d67ff9f244')
        );

        self::assertEquals(Uuid::fromString('b9e93325-b2fb-449f-b3da-23d67ff9f244'), $sut->serviceId);
    }
}
