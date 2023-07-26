<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\DisableService;

use App\ServiceManager\Application\Command\DisableService\DisableServiceCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\DisableService\DisableServiceCommand
 */
final class DisableExternalServiceCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new DisableServiceCommand(
            Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec')
        );

        $this->assertEquals(Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec'), $command->externalServiceId);
    }
}
