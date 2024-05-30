<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\ChangePasswordCommand;
use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

#[AsMessageHandler]
final readonly class ChangePasswordHandler
{
    public function __construct(
        private UserStoreInterface $userStore,
        private UserPasswordHasherInterface $hasher,
        private EventDispatcherInterface $eventDispatcher,
        private TokenStorageInterface $tokenStorage
    ) {}

    public function __invoke(ChangePasswordCommand $command): void
    {
        $account = $this->userStore->get($command->userId);
        $hashedPassword = $this->hasher->hashPassword($account, $command->newPassword);
        $account->changePassword($hashedPassword);

        $this->userStore->store($account);

        $event = new UserPasswordWasChangedEvent($account->getId(), new \DateTimeImmutable());
        $this->eventDispatcher->dispatch($event);

        // refresh user if password changed user roles
        $token = new UsernamePasswordToken($account, Firewall::NAME_GUI, $account->getRoles());
        $this->tokenStorage->setToken($token);
    }
}
