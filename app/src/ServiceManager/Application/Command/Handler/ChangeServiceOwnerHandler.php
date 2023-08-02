<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\ChangeServiceOwnerCommand;
use App\ServiceManager\Domain\Store\ServiceBoardStoreInterface;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ChangeServiceOwnerHandler
{
    private ServiceStoreInterface $externalServiceStore;
    private ServiceBoardStoreInterface $serviceBoardStore;

    public function __construct(ServiceStoreInterface $externalServiceStore, ServiceBoardStoreInterface $serviceBoardStore)
    {
        $this->externalServiceStore = $externalServiceStore;
        $this->serviceBoardStore = $serviceBoardStore;
    }

    public function __invoke(ChangeServiceOwnerCommand $command): void
    {
        $board = $this->serviceBoardStore->get($command->boardMemberId);
        $service = $board->getService();

        $service->changeOwner($board);
        $this->externalServiceStore->save($service, true);
    }
}
