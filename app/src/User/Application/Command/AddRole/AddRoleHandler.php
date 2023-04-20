<?php

declare(strict_types=1);

namespace App\User\Application\Command\AddRole;

use App\User\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class AddRoleHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(AddRoleCommand $command): void
    {
        $user = $this->userStore->get($command->userId);
        $user->addRole($command->role);

        $this->userStore->store($user);
    }
}
