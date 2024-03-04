<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\DisableServiceCommand;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DisableServiceHandler
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(DisableServiceCommand $command): void
    {
        try {
            $externalService = $this->externalServiceStore->get($command->externalServiceId);
        } catch (\RuntimeException) {
            return;
        }

        $externalService->updateStatus(ServiceStatus::inactive());
        $this->externalServiceStore->save($externalService, true);
    }
}
