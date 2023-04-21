<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\ChangeServiceOwner;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\User\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ChangeServiceOwnerHandler
{
    private UserStoreInterface $userStore;
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(UserStoreInterface $userStore, ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->userStore = $userStore;
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(ChangeServiceOwnerCommand $command): void
    {
        $currentOwner = $this->userStore->get($command->currentOwnerId);
        $newOwner = $this->userStore->get($command->newOwnerId);

        $service = $this->externalServiceStore->find($command->serviceId);

        $service->changeOwner($newOwner);
        $this->externalServiceStore->save($service, true);
    }
}
