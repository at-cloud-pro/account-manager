<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command;

use App\ServiceManager\Application\Command\EnableServiceCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

final class EnableExternalServiceCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new EnableServiceCommand(
            Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec')
        );

        $this->assertEquals(Uuid::fromString('82edce1d-b9d0-4b45-b5c9-6cfd51f464ec'), $command->externalServiceId);
    }
}
