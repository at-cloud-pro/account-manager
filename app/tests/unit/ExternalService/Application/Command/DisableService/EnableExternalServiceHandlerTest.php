<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\DisableService;

use App\ExternalService\Application\Command\DisableService\DisableExternalServiceCommand;
use App\ExternalService\Application\Command\DisableService\DisableExternalServiceHandler;
use App\ExternalService\Application\Command\EnableService\EnableExternalServiceCommand;
use App\ExternalService\Application\Command\EnableService\EnableExternalServiceHandler;
use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EnableExternalServiceHandlerTest extends TestCase
{
    public function testDisableExternalServiceWhenExists(): void
    {
        $externalService = $this->createMock(ExternalService::class);

        $externalServiceStore = $this->createMock(ExternalServiceStoreInterface::class);
        $externalServiceStore
            ->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('ef1a1bcf-2a2c-4653-87be-88fa798d728d'))
            ->willReturn($externalService);
        $externalServiceStore
            ->expects($this->once())
            ->method('save')
            ->with($this->equalTo($externalService), true);

        $externalService->expects($this->once())
            ->method('updateStatus')
            ->with(ExternalServiceStatus::active());

        $command = new EnableExternalServiceCommand(Uuid::fromString('ef1a1bcf-2a2c-4653-87be-88fa798d728d'));
        $handler = new EnableExternalServiceHandler($externalServiceStore);

        $handler($command);
    }
}
