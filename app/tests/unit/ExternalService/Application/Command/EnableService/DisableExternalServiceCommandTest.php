<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\DisableService;

use App\ExternalService\Application\Command\DisableService\DisableExternalServiceCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\Application\Command\DisableService\DisableExternalServiceCommand
 */
final class DisableExternalServiceCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new DisableExternalServiceCommand(
            Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec')
        );

        $this->assertEquals(Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec'), $command->externalServiceId);
    }
}
