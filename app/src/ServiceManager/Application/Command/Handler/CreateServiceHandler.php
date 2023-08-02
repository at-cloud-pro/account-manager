<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Internal\CurrentTimeTrait;
use App\ServiceManager\Application\Command\CreateServiceCommand;
use App\ServiceManager\Application\Event\ServiceWasCreatedEvent;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final class CreateServiceHandler
{
    use CurrentTimeTrait;

    private ServiceStoreInterface $externalServiceStore;
    private EventDispatcherInterface $eventDispatcher;
    private UserStoreInterface $userStore;

    public function __construct(
        ServiceStoreInterface $externalServiceStore,
        UserStoreInterface $userStore,
        EventDispatcherInterface $eventDispatcher
    ) {
        $this->externalServiceStore = $externalServiceStore;
        $this->eventDispatcher = $eventDispatcher;
        $this->userStore = $userStore;
    }

    public function __invoke(CreateServiceCommand $command): void
    {
        $user = $this->userStore->get($command->creatorId);

        $service = new Service(
            Uuid::v4(),
            $command->friendlyName,
            $command->canonicalName,
            $user
        );

        $this->externalServiceStore->save($service, true);

        /** @var User $owner */
        $owner = $service->getOwner();

        $event = new ServiceWasCreatedEvent(
            $service->getId(),
            $owner->getId(),
            new \DateTimeImmutable()
        );
        $this->eventDispatcher->dispatch($event);
    }
}
