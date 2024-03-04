<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\Handler\RemoveRoleHandler;
use App\ServiceManager\Application\Command\RemoveRoleCommand;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RemoveRoleHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $serviceRoleMock = $this->createMock(ServiceRole::class);
        $serviceRoleStoreMock = $this->createMock(ServiceRoleStoreInterface::class);

        $serviceRoleStoreMock
            ->method('get')
            ->with(Uuid::fromString('18322f6e-0518-47e7-b9e2-8e24129b7800'))
            ->willReturn($serviceRoleMock)
        ;

        $serviceRoleStoreMock
            ->expects(self::once())
            ->method('remove')
            ->with($serviceRoleMock)
        ;

        $command = new RemoveRoleCommand(Uuid::fromString('18322f6e-0518-47e7-b9e2-8e24129b7800'));
        $sut = new RemoveRoleHandler($serviceRoleStoreMock);
        $sut($command);
    }
}
