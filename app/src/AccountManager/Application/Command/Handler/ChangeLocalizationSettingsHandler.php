<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ChangeLocalizationSettingsCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ChangeLocalizationSettingsHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(ChangeLocalizationSettingsCommand $command): void
    {
        $user = $this->userStore->get($command->accountId);

        $user->setAppLanguage($command->appLanguage);
        $user->setCountry($command->country);

        $this->userStore->store($user);
    }
}
