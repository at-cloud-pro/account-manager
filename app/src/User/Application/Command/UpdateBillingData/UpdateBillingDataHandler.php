<?php

declare(strict_types=1);

namespace App\User\Application\Command\UpdateBillingData;

use App\User\Domain\UserStoreInterface;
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
        
        $user->setBillingAddress($command->address);
        $user->setBillingCompanyName($command->companyName);
        $user->setBillingTaxIdentifier($command->taxIdentifier);
        $user->setBillingCourtRegistryIdentifier($command->courtRegistryIdentifier);
        
        $this->userStore->store($user);
    }
}
