<?php

declare(strict_types=1);

namespace App\User\Application\Command\UnmarkUser;

use App\User\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Security\Core\Security;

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
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $currentUser */
        $currentUser = $this->security->getUser();

        $userToBeUnmarked = $this->userStore->get($command->userId);
        $userToBeUnmarked->unmark($currentUser);

        $this->userStore->store($userToBeUnmarked);
    }
}
