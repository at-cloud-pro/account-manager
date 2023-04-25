<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\DisableService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DisableExternalServiceHandler
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(DisableExternalServiceCommand $command): void
    {
        try {
            $externalService = $this->externalServiceStore->get($command->externalServiceId);
        } catch (\RuntimeException) {
            return;
        }

        $externalService->updateStatus(ExternalServiceStatus::inactive());
        $this->externalServiceStore->save($externalService, true);
    }
}
