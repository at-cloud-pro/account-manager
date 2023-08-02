<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\CreateEnvironmentCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateEnvironmentHandler
{
    private ServiceStoreInterface $serviceStore;

    public function __construct(ServiceStoreInterface $serviceStore)
    {
        $this->serviceStore = $serviceStore;
    }

    public function __invoke(CreateEnvironmentCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);

        $environment = new ServiceEnvironment(
            $command->id,
            $command->host,
            $command->url,
            $command->name,
            $command->type
        );

        $service->addEnvironment($environment);
        $this->serviceStore->save($service, true);
    }
}
