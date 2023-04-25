<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\EnableService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnableExternalServiceHandler
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    public function __invoke(EnableExternalServiceCommand $command): void
    {
        try {
            $externalService = $this->externalServiceStore->get($command->externalServiceId);
        } catch (\RuntimeException) {
            return;
        }

        $externalService->updateStatus(ExternalServiceStatus::active());

        $this->externalServiceStore->save($externalService, true);
    }
}
