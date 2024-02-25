<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\Handler;

use App\ServiceManager\Application\Command\RemoveBoardMemberCommand;
use App\ServiceManager\Domain\Store\ServiceBoardStoreInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RemoveBoardMemberHandler
{
    private ServiceBoardStoreInterface $serviceBoardStore;

    public function __construct(ServiceBoardStoreInterface $serviceBoardStore)
    {
        $this->serviceBoardStore = $serviceBoardStore;
    }

    public function __invoke(RemoveBoardMemberCommand $command): void
    {
        $board = $this->serviceBoardStore->get($command->boardMemberId);
        $this->serviceBoardStore->remove($board, true);
    }
}
