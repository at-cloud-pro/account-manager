<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\RemoveRoleCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RemoveRoleCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $sut = new RemoveRoleCommand(
            Uuid::fromString('ffcb60c4-60f1-4c31-ba90-20de3b41302a')
        );

        self::assertEquals(Uuid::fromString('ffcb60c4-60f1-4c31-ba90-20de3b41302a'), $sut->roleId);
    }
}
