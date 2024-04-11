<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ForceUserPasswordChangeCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ForceUserPasswordChangeHandler
{
    public function __construct(private UserStoreInterface $userStore) {}

    public function __invoke(ForceUserPasswordChangeCommand $command): void
    {
        $user = $this->userStore->get($command->userId);

        $user->forcePasswordChange();
        $user->invalidateAllTrustedDevices();

        $this->userStore->store($user);
    }
}
