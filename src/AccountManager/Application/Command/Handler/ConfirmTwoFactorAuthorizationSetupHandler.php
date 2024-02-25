<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ConfirmTwoFactorAuthorizationSetupCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ConfirmTwoFactorAuthorizationSetupHandler
{
    public function __construct(private UserStoreInterface $userStore) {}

    public function __invoke(ConfirmTwoFactorAuthorizationSetupCommand $command): void
    {
        $user = $this->userStore->get($command->userId);

        $user->confirmTwoFactorAuthenticationSetupSuccess();

        $this->userStore->store($user);
    }
}
