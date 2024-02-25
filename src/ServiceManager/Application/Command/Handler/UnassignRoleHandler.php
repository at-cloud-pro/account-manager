<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\UnassignRoleCommand;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class UnassignRoleHandler
{
    public function __construct(
        private ProfileStoreInterface $profileStore,
        private ServiceRoleStoreInterface $serviceRoleStore
    ) {}

    public function __invoke(UnassignRoleCommand $command): void
    {
        $profile = $this->profileStore->get($command->roleId);
        $role = $this->serviceRoleStore->get($command->profileId);

        $profile->unassignRole($role);
        $this->profileStore->add($profile);
    }
}
