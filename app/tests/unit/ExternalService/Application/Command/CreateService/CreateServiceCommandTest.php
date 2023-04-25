<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\CreateService;

use App\ExternalService\Application\Command\CreateService\CreateServiceCommand;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\Application\Command\CreateService\CreateServiceCommand
 */
final class CreateServiceCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $command = new CreateServiceCommand(
            Uuid::fromString('7c66fbcb-dd6d-44df-99df-c2fa06b8f4dc'),
            'my-service',
            'Test Service',
            Uuid::fromString('ef55809b-7c80-4210-a55d-056e33a2e453')
        );

        $this->assertEquals(Uuid::fromString('7c66fbcb-dd6d-44df-99df-c2fa06b8f4dc'), $command->id);
        $this->assertSame('my-service', $command->canonicalName);
        $this->assertSame('Test Service', $command->friendlyName);
        $this->assertEquals(Uuid::fromString('ef55809b-7c80-4210-a55d-056e33a2e453'), $command->creatorId);
    }
}
