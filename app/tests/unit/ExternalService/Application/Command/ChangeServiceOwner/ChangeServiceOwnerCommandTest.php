<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\ChangeServiceOwner;

use App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand
 */
final class ChangeServiceOwnerCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new ChangeServiceOwnerCommand(
            Uuid::fromString('5cecbc18-09fd-4405-8545-21f55671f7c7'),
            Uuid::fromString('18e7ac33-d0c2-4e65-9b0f-17c120ae05a4'),
            Uuid::fromString('31360be8-edab-4197-957f-8cf763cf4bbe'),
        );
        $this->assertEquals(Uuid::fromString('5cecbc18-09fd-4405-8545-21f55671f7c7'), $command->serviceId);
        $this->assertEquals(Uuid::fromString('18e7ac33-d0c2-4e65-9b0f-17c120ae05a4'), $command->currentOwnerId);
        $this->assertEquals(Uuid::fromString('31360be8-edab-4197-957f-8cf763cf4bbe'), $command->newOwnerId);
    }
}
