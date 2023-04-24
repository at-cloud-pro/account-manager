<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\ChangeServiceOwner;

use App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerHandler;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerHandler
 */
final class ChangeServiceOwnerHandlerTest extends TestCase
{
    public function testChangeServiceOwner(): void
    {
        $currentOwner = $this->createStub(User::class);
        $currentOwner
            ->method('getId')
            ->willReturn(Uuid::fromString('aa2cbf5c-ba07-4b0c-a016-55041803805e'))
        ;

        $newOwner = $this->createStub(User::class);
        $newOwner
            ->method('getId')
            ->willReturn(Uuid::fromString('9c86da41-9340-4dc5-90cd-f80e352a4583'))
        ;

        $service = $this->createStub(ExternalService::class);

        $userStore = $this->createMock(UserStoreInterface::class);
        $userStore
            ->expects($this->exactly(2))
            ->method('get')
            ->willReturnOnConsecutiveCalls($currentOwner, $newOwner)
        ;

        $externalServiceStore = $this->createMock(ExternalServiceStoreInterface::class);
        $externalServiceStore->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('967a5b4e-bb74-4c7d-9ade-fcb9949dc193'))
            ->willReturn($service)
        ;
        $externalServiceStore->expects($this->once())
            ->method('save')
            ->with($service, true)
        ;

        $command = new ChangeServiceOwnerCommand(
            Uuid::fromString('967a5b4e-bb74-4c7d-9ade-fcb9949dc193'),
            Uuid::fromString('aa2cbf5c-ba07-4b0c-a016-55041803805e'),
            Uuid::fromString('9c86da41-9340-4dc5-90cd-f80e352a4583')
        );

        $handler = new ChangeServiceOwnerHandler($userStore, $externalServiceStore);
        $handler($command);
    }
}
