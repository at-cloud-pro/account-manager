<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\AddRoleCommand;
use App\AccountManager\Domain\Exception\RoleRuleException;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Domain\UserRole;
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
        $rolesAdminCannotHave = [
            UserRole::ServiceCreator,
            UserRole::LimitlessServiceCreator,
        ];

        $user = $this->userStore->get($command->accountId);

        $userIsAdmin = in_array(UserRole::Administrator, $user->listRoles(), true);

        if ($userIsAdmin && in_array($command->role, $rolesAdminCannotHave, true)) {
            throw RoleRuleException::userOwningRoleCannotHaveAddedRole(UserRole::Administrator, $command->role);
        }

        if (UserRole::Administrator === $command->role) {
            $user->removeRole(UserRole::ServiceCreator);
            $user->removeRole(UserRole::LimitlessServiceCreator);
        }

        $user->addRole($command->role);

        $this->userStore->store($user);
    }
}
