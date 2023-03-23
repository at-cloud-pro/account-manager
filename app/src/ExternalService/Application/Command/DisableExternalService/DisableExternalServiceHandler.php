<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\DisableExternalService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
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
        /** @var ExternalService $externalService */
        $externalService = $this->externalServiceStore->find($command->externalServiceId);
        $externalService->updateStatus(ExternalServiceStatus::inactive());

        $this->externalServiceStore->save($externalService, true);
    }
}
