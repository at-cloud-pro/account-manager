<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\UnmarkUserCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UnmarkUserHandler
{
    private UserStoreInterface $userStore;
    private Security $security;

    public function __construct(UserStoreInterface $userStore, Security $security)
    {
        $this->userStore = $userStore;
        $this->security = $security;
    }

    public function __invoke(UnmarkUserCommand $command): void
    {
        /** @var User $currentUser */
        $currentUser = $this->security->getUser();

        $user = $this->userStore->get($command->userId);
        $user->unmark($currentUser);

        $this->userStore->store($user);
    }
}
