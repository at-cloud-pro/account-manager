<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\AddBoardMember;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberCommand;
use App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberHandler;
use App\ServiceManager\Domain\Exception\BoardMemberAlreadyExistsException;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Command\AddBoardMember\AddBoardMemberHandler
 */
final class AddBoardMemberHandlerTest extends TestCase
{
    public function testInvokeAddsBoardMemberToService(): void
    {
        $user = $this->createStub(User::class);

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock->expects($this->once())
            ->method('getByEmail')
            ->with('test@example.com')
            ->willReturn($user)
        ;

        $service = $this->createMock(Service::class);
        $service
            ->expects($this->once())
            ->method('addBoardMember')
            ->with($user, ServiceBoardMemberType::Manager)
        ;
        $service
            ->expects($this::once())
            ->method('hasBoardMember')
            ->with($user)
            ->willReturn(false)
        ;

        $serviceStoreMock = $this->createMock(ServiceStoreInterface::class);
        $serviceStoreMock->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b'))
            ->willReturn($service)
        ;
        $serviceStoreMock->expects($this->once())
            ->method('save')
            ->with($service, true)
        ;

        $command = new AddBoardMemberCommand('test@example.com', Uuid::fromString('d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b'));

        $handler = new AddBoardMemberHandler($userStoreMock, $serviceStoreMock);
        $handler($command);
    }

    public function testCaseWhenBoardMemberAlreadyExists(): void
    {
        $user = $this->createStub(User::class);
        $user
            ->method('getEmail')
            ->willReturn('test@example.com')
        ;

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock->expects($this->once())
            ->method('getByEmail')
            ->with('test@example.com')
            ->willReturn($user)
        ;

        $service = $this->createMock(Service::class);
        $service
            ->method('getId')
            ->willReturn(Uuid::fromString('d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b'))
        ;
        $service
            ->expects($this::once())
            ->method('hasBoardMember')
            ->with($user)
            ->willReturn(true)
        ;

        $serviceStoreMock = $this->createMock(ServiceStoreInterface::class);
        $serviceStoreMock->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b'))
            ->willReturn($service)
        ;

        $command = new AddBoardMemberCommand('test@example.com', Uuid::fromString('d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b'));

        $this->expectException(BoardMemberAlreadyExistsException::class);
        $this->expectExceptionMessage('Board member already exists for this service. (userEmail: test@example.com, serviceId: d49adf2f-8fdb-4c2b-b496-3dc4cee6b83b)');

        $handler = new AddBoardMemberHandler($userStoreMock, $serviceStoreMock);
        $handler($command);
    }
}
