<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\MarkAccountForRemovalCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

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
