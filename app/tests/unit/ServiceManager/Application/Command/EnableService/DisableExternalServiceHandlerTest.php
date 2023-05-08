<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\DisableService;

use App\ServiceManager\Application\Command\DisableService\DisableServiceCommand;
use App\ServiceManager\Application\Command\DisableService\DisableServiceHandler;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\DisableService\DisableServiceHandler
 */
final class DisableExternalServiceHandlerTest extends TestCase
{
    public function testDisableExternalServiceWhenExists(): void
    {
        $externalService = $this->createMock(Service::class);

        $externalServiceStore = $this->createMock(ServiceStoreInterface::class);
        $externalServiceStore
            ->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('ef1a1bcf-2a2c-4653-87be-88fa798d728d'))
            ->willReturn($externalService)
        ;
        $externalServiceStore
            ->expects($this->once())
            ->method('save')
            ->with($this->equalTo($externalService), true)
        ;

        $externalService->expects($this->once())
            ->method('updateStatus')
            ->with(ServiceStatus::inactive())
        ;

        $command = new DisableServiceCommand(Uuid::fromString('ef1a1bcf-2a2c-4653-87be-88fa798d728d'));
        $handler = new DisableServiceHandler($externalServiceStore);

        $handler($command);
    }
}
