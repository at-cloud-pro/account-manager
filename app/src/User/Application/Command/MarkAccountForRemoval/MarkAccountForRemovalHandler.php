<?php

declare(strict_types=1);

namespace App\User\Application\Command\MarkAccountForRemoval;

use App\User\Domain\Store\UserStoreInterface;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Security\Core\Security;

#[AsMessageHandler]
final class MarkAccountForRemovalHandler
{
    private UserStoreInterface $userStore;
    private Security $security;

    public function __construct(UserStoreInterface $userStore, Security $security)
    {
        $this->userStore = $userStore;
        $this->security = $security;
    }

    public function __invoke(MarkAccountForRemovalCommand $command): void
    {
        /** @var User $initiator not null because this command runs only for logged in users */
        $initiator = $this->security->getUser();

        $user = $this->userStore->get($command->userId);
        $user->markAccountForRemoval($initiator);

        $this->userStore->store($user);
    }
}
