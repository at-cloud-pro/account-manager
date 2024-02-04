<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\CreateRoleCommand;
use App\ServiceManager\Application\Command\RemoveRoleCommand;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RemoveRoleHandler
{
    public function __construct(private ServiceRoleStoreInterface $serviceRoleStore) {}

    public function __invoke(RemoveRoleCommand $command): void
    {
        $role = $this->serviceRoleStore->get($command->roleId);
        $this->serviceRoleStore->remove($role);
    }
}
