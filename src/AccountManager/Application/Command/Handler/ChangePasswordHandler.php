<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsMessageHandler]
final readonly class ChangePasswordHandler
{
    public function __construct(
        private UserStoreInterface $userStore,
        private UserPasswordHasherInterface $hasher,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function __invoke(ChangePasswordCommand $command): void
    {
        $account = $this->userStore->get($command->userId);
        $hashedPassword = $this->hasher->hashPassword($account, $command->newPassword);
        $account->changePassword($hashedPassword);

        $this->userStore->store($account);

        $event = new UserPasswordWasChangedEvent($account->getId(), new \DateTimeImmutable());
        $this->eventDispatcher->dispatch($event);
    }
}
