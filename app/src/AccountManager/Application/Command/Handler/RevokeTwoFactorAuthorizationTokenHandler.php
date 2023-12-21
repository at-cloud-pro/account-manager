<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\RevokeTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RevokeTwoFactorAuthorizationTokenHandler
{
    public function __construct(private UserStoreInterface $userStore) {}

    public function __invoke(RevokeTwoFactorAuthorizationTokenCommand $command): void
    {
        $user = $this->userStore->get($command->userId);

        $user->revokeTwoFactorAuthorization();

        $this->userStore->store($user);
    }
}
