<?php

declare(strict_types=1);

namespace App\User\Application\Command\MarkAccountForRemoval;

use App\User\Domain\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class MarkAccountForRemovalHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(MarkAccountForRemovalCommand $command): void
    {
        $user = $this->userStore->get($command->userId);
        $user->markAccountForRemoval();

        $this->userStore->store($user);
    }
}
