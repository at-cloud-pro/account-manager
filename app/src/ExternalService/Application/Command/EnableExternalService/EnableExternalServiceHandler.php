<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\EnableExternalService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnableExternalServiceHandler
{
    private ExternalServiceRepository $externalServiceRepository;

    public function __construct(ExternalServiceRepository $externalServiceRepository)
    {
        $this->externalServiceRepository = $externalServiceRepository;
    }

    public function __invoke(EnableExternalServiceCommand $command): void
    {
        $externalService = $this->externalServiceRepository->find($command->externalServiceId);
        $externalService->updateStatus(ExternalServiceStatus::active());

        $this->externalServiceRepository->save($externalService, true);
    }
}
