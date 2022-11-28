<?php

declare(strict_types=1);

namespace App\User\Application\Command\UnmarkUser;

use App\User\Domain\Store\UserStoreInterface;
use App\User\Infrastructure\Doctrine\Entity\User\User;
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
        /** @var User $currentUser */
        $currentUser = $this->security->getUser();

        $user = $this->userStore->get($command->userId);
        $user->unmark($currentUser);

        $this->userStore->store($user);
    }
}
