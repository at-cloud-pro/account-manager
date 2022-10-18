<?php

declare(strict_types=1);

namespace App\User\Application\Command\UnmarkUser;

use App\User\Domain\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UnmarkUserHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(UnmarkUserCommand $command): void
    {
        $user = $this->userStore->get($command->userId);
        $user->unmark();

        $this->userStore->store($user);
    }
}
