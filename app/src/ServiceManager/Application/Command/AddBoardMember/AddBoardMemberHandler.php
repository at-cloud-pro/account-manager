<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\AddBoardMember;

use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\User\Domain\Store\UserStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class AddBoardMemberHandler
{
    private UserStoreInterface $userStore;
    private ServiceStoreInterface $serviceStore;

    public function __construct(UserStoreInterface $userStore, ServiceStoreInterface $serviceStore)
    {
        $this->userStore = $userStore;
        $this->serviceStore = $serviceStore;
    }

    public function __invoke(AddBoardMemberCommand $command): void
    {
        $user = $this->userStore->getByEmail($command->userEmail);
        $service = $this->serviceStore->get($command->serviceId);

        $service->addBoardMember($user, ServiceBoardMemberType::Manager);
        $this->serviceStore->save($service, true);
    }
}
