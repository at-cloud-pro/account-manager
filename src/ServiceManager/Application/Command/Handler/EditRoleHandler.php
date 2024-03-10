<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\EditRoleCommand;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EditRoleHandler
{
    public function __construct(private ServiceRoleStoreInterface $serviceRoleStore) {}

    public function __invoke(EditRoleCommand $command): void
    {
        $role = $this->serviceRoleStore->get($command->roleId);

        $role->updateApiValue($command->apiValue);
        $role->updateFriendlyName($command->friendlyName);
        $role->updateDescription($command->description);
        $role->setIsDefault($command->isDefault);

        $this->serviceRoleStore->save($role);
    }
}
