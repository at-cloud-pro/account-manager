<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\UpdateServiceMetadataCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UpdateServiceMetadataHandler
{
    private ServiceStoreInterface $repository;

    public function __construct(ServiceStoreInterface $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(UpdateServiceMetadataCommand $command): void
    {
        $service = $this->repository->get($command->serviceId);

        $service->setDescription($command->description);
        $service->setUrl($command->url);
        $service->setTags($command->tags);

        $this->repository->save($service);
    }
}
