<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Command\CreateService;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Application\Command\CreateService\CreateServiceCommand;
use App\ServiceManager\Application\Command\CreateService\CreateServiceHandler;
use App\ServiceManager\Application\Event\ServiceWasCreatedEvent;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\ServiceManager\Application\Command\CreateService\CreateServiceHandler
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

        $externalServiceStore = $this->createMock(ServiceStoreInterface::class);
        $externalServiceStore->expects($this->once())
            ->method('save')
            ->with(self::callback(function (Service $service) {
                $this->assertInstanceOf(Service::class, $service);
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
