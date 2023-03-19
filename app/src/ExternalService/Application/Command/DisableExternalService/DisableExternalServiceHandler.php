<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\DisableExternalService;

use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DisableExternalServiceHandler
{
    private ExternalServiceRepository $externalServiceRepository;

    public function __construct(ExternalServiceRepository $externalServiceRepository)
    {
        $this->externalServiceRepository = $externalServiceRepository;
    }

    public function __invoke(DisableExternalServiceCommand $command): void
    {
        $externalService = $this->externalServiceRepository->find($command->externalServiceId);
        $externalService->updateStatus(ExternalServiceStatus::inactive());

        $this->externalServiceRepository->save($externalService, true);
    }
}
