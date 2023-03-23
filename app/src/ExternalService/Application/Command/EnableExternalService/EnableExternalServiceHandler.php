<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\EnableExternalService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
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
        /** @var ExternalService $externalService */
        $externalService = $this->externalServiceStore->find($command->externalServiceId);
        $externalService->updateStatus(ExternalServiceStatus::active());

        $this->externalServiceStore->save($externalService, true);
    }
}
