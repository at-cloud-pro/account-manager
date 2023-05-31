<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\ChangeServiceOwner;

use App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand
 */
final class ChangeServiceOwnerCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new ChangeServiceOwnerCommand(Uuid::fromString('5cecbc18-09fd-4405-8545-21f55671f7c7'));
        $this->assertEquals(Uuid::fromString('5cecbc18-09fd-4405-8545-21f55671f7c7'), $command->boardMemberId);
    }
}
