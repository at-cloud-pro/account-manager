<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\RemoveBoardMember;

use App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberCommand;
use App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberHandler;
use App\ServiceManager\Domain\Store\ServiceBoardStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\RemoveBoardMember\RemoveBoardMemberHandler
 */
final class RemoveBoardMemberHandlerTest extends TestCase
{
    public function testInvokeRemovesBoardMemberFromStore(): void
    {
        $board = $this->createStub(ServiceBoard::class);

        $serviceBoardStoreMock = $this->createMock(ServiceBoardStoreInterface::class);
        $serviceBoardStoreMock->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('b990478a-cdaf-4573-b6b3-8072c12b1002'))
            ->willReturn($board)
        ;
        $serviceBoardStoreMock->expects($this->once())
            ->method('remove')
            ->with($board, true)
        ;

        $command = new RemoveBoardMemberCommand(Uuid::fromString('b990478a-cdaf-4573-b6b3-8072c12b1002'));

        $handler = new RemoveBoardMemberHandler($serviceBoardStoreMock);
        $handler->__invoke($command);
    }
}
