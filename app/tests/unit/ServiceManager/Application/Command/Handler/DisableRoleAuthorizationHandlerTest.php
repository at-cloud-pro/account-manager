<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\DisableRoleAuthorizationCommand;
use App\ServiceManager\Application\Command\Handler\DisableRoleAuthorizationHandler;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class DisableRoleAuthorizationHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $serviceMock = $this->createMock(Service::class);
        $serviceMock
            ->expects(self::once())
            ->method('disableRoleAuthorization')
        ;

        $serviceStoreMock = $this->createMock(ServiceStoreInterface::class);
        $serviceStoreMock
            ->method('get')
            ->with(Uuid::fromString('239520ba-baf7-481c-b707-02bf9c688001'))
            ->willReturn($serviceMock)
        ;

        $serviceStoreMock
            ->expects(self::once())
            ->method('save')
            ->with($serviceMock)
        ;

        $command = new DisableRoleAuthorizationCommand(Uuid::fromString('239520ba-baf7-481c-b707-02bf9c688001'));
        $sut = new DisableRoleAuthorizationHandler($serviceStoreMock);

        $sut($command);
    }
}
