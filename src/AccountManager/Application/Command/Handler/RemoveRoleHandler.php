<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\RemoveRoleCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class RemoveRoleHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(RemoveRoleCommand $command): void
    {
        $user = $this->userStore->get($command->userId);
        $user->removeRole($command->role);

        $this->userStore->store($user);
    }
}
