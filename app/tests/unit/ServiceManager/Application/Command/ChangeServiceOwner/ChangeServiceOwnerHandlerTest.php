<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\ChangeServiceOwner;

use App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerHandler;
use App\ServiceManager\Domain\Store\ServiceBoardStoreInterface;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerHandler
 */
final class ChangeServiceOwnerHandlerTest extends TestCase
{
    public function testChangeServiceOwner(): void
    {
        $boardMemberStub = $this->createStub(ServiceBoard::class);

        $boardStoreMock = $this->createMock(ServiceBoardStoreInterface::class);
        $boardStoreMock
            ->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('967a5b4e-bb74-4c7d-9ade-fcb9949dc193'))
            ->willReturn($boardMemberStub)
        ;

        $serviceStoreMock = $this->createMock(ServiceStoreInterface::class);
        $serviceStoreMock->expects($this->once())
            ->method('save')
        ;

        $command = new ChangeServiceOwnerCommand(Uuid::fromString('967a5b4e-bb74-4c7d-9ade-fcb9949dc193'));

        $handler = new ChangeServiceOwnerHandler($serviceStoreMock, $boardStoreMock);
        $handler($command);
    }
}
