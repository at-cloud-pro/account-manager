<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\EnableServiceCommand;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnableServiceHandler
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(EnableServiceCommand $command): void
    {
        try {
            $externalService = $this->externalServiceStore->get($command->externalServiceId);
        } catch (\RuntimeException) {
            return;
        }

        $externalService->updateStatus(ServiceStatus::active());

        $this->externalServiceStore->save($externalService, true);
    }
}
