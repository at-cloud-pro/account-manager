<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Application\Command;

use App\AccountManager\Application\Command\ForgetTrustedDevicesCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ForgetTrustedDevicesCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new ForgetTrustedDevicesCommand(Uuid::fromString('6e6fc814-6694-4be2-9070-afec2e3edf85'));

        self::assertEquals(
            Uuid::fromString('6e6fc814-6694-4be2-9070-afec2e3edf85'),
            $command->userId
        );
    }
}
