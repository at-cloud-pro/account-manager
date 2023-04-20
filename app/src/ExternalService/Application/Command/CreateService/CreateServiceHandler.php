<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\CreateService;
use App\Common\Internal\CurrentTimeTrait;
use App\ExternalService\Application\Event\ServiceWasCreatedEvent;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final class CreateServiceHandler
{
    use CurrentTimeTrait;

    private ExternalServiceStoreInterface $externalServiceStore;
    private EventDispatcherInterface $eventDispatcher;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore, EventDispatcherInterface $eventDispatcher)
    {
        $this->externalServiceStore = $externalServiceStore;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function __invoke(CreateServiceCommand $command): void
    {
        $service = new ExternalService(
            Uuid::v4(),
            $command->friendlyName,
            $command->canonicalName
        );

        $this->externalServiceStore->save($service, true);

        $event = new ServiceWasCreatedEvent($service->getId(), new \DateTimeImmutable());
        $this->eventDispatcher->dispatch($event);
    }
}
