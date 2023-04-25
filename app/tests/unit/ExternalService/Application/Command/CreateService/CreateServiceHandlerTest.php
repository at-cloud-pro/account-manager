<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Application\Command\CreateService;

use App\ExternalService\Application\Command\CreateService\CreateServiceCommand;
use App\ExternalService\Application\Command\CreateService\CreateServiceHandler;
use App\ExternalService\Application\Event\ServiceWasCreatedEvent;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\ExternalService\Application\Command\CreateService\CreateServiceHandler
 *
 * @internal
 */
final class CreateServiceHandlerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userStore = $this->createMock(UserStoreInterface::class);

        $user = $this->createStub(User::class);
        $user
            ->method('getId')
            ->willReturn(Uuid::fromString('eaed6c3f-4433-41bc-83f4-07d6bb8ac2d9'))
        ;

        $userStore
            ->expects($this->once())
            ->method('get')
            ->with(Uuid::fromString('eaed6c3f-4433-41bc-83f4-07d6bb8ac2d9'))
            ->willReturn($user)
        ;

        $externalServiceStore = $this->createMock(ExternalServiceStoreInterface::class);
        $externalServiceStore->expects($this->once())
            ->method('save')
            ->with(self::callback(function (ExternalService $service) {
                $this->assertInstanceOf(ExternalService::class, $service);
                $this->assertInstanceOf(User::class, $service->getOwner());
                $this->assertSame('My Service', $service->getFriendlyName());
                $this->assertSame('my-service', $service->getCanonicalName());
                $this->assertCount(0, $service->getEnvironments());
                $this->assertCount(0, $service->getProfiles());
                $this->assertCount(1, $service->getBoard());

                return true;
            }))
        ;

        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $eventDispatcher->expects($this->once())
            ->method('dispatch')
            ->with(self::callback(function (ServiceWasCreatedEvent $event) {
                $this->assertSame('eaed6c3f-4433-41bc-83f4-07d6bb8ac2d9', $event->ownerId->toRfc4122());

                return true;
            }))
        ;

        $command = new CreateServiceCommand(
            Uuid::fromString('4c0651a0-03bc-4539-8cb3-d3e44bd4a900'),
            'my-service',
            'My Service',
            Uuid::fromString('eaed6c3f-4433-41bc-83f4-07d6bb8ac2d9')
        );

        $handler = new CreateServiceHandler(
            $externalServiceStore,
            $userStore,
            $eventDispatcher
        );

        $handler($command);
    }
}
