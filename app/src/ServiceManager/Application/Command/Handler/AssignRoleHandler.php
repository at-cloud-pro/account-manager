<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\AssignRoleCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class AssignRoleHandler
{
    public function __construct(
        private ProfileStoreInterface $profileStore,
        private ServiceRoleStoreInterface $serviceRoleStore
    ) {}

    public function __invoke(AssignRoleCommand $command): void
    {
        $profile = $this->profileStore->get($command->profileId);
        $role = $this->serviceRoleStore->get($command->roleId);

        $profile->assignRole($role);
        $this->profileStore->add($profile);
    }
}
