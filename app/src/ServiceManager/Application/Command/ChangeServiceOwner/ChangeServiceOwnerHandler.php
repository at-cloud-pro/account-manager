<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\ChangeServiceOwner;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\User\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ChangeServiceOwnerHandler
{
    private UserStoreInterface $userStore;
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(UserStoreInterface $userStore, ServiceStoreInterface $externalServiceStore)
    {
        $this->userStore = $userStore;
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(ChangeServiceOwnerCommand $command): void
    {
        $currentOwner = $this->userStore->get($command->currentOwnerId);
        $newOwner = $this->userStore->get($command->newOwnerId);

        $service = $this->externalServiceStore->get($command->serviceId);

        $service->changeOwner($newOwner);
        $this->externalServiceStore->save($service, true);
    }
}
