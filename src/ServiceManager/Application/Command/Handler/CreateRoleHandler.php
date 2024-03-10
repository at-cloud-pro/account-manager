<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\CreateRoleCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class CreateRoleHandler
{
    public function __construct(private ServiceStoreInterface $serviceStore) {}

    public function __invoke(CreateRoleCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);
        $service->addRole(
            Uuid::v4(),
            $command->friendlyName,
            $command->apiValue,
            $command->description,
            $command->isDefault
        );

        $this->serviceStore->save($service);
    }
}
