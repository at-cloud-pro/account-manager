<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\AddRoleCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class AddRoleHandler
{
    public function __construct(private ServiceStoreInterface $serviceStore) {}

    public function __invoke(AddRoleCommand $command): void
    {
        $service = $this->serviceStore->get($command->serviceId);
        $service->addRole(
            $command->friendlyName,
            $command->apiValue,
            $command->description
        );

        $this->serviceStore->save($service);
    }
}
