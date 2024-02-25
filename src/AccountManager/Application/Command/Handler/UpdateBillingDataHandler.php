<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\UpdateBillingDataCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\UserBillingData;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UpdateBillingDataHandler
{
    private UserStoreInterface $userStore;

    public function __construct(UserStoreInterface $userStore)
    {
        $this->userStore = $userStore;
    }

    public function __invoke(UpdateBillingDataCommand $command): void
    {
        $user = $this->userStore->get($command->userId);

        $billingData = new UserBillingData(
            $command->address,
            $command->companyName,
            $command->taxIdentifier,
            $command->courtRegistryIdentifier
        );

        $user->updateBillingData($billingData);

        $this->userStore->store($user);
    }
}
