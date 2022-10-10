<?php

declare(strict_types=1);

namespace App\Service\UserPasswordChanger;

use App\Entity\User;
use App\Events\UserPasswordChanged;
use App\Repository\UserRepository;
use App\Service\DateTime\DateTimeFactoryInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Security;

final class CurrentUserPasswordChanger implements CurrentUserPasswordChangerInterface
{
    private Security $security;
    private UserPasswordHasherInterface $hasher;
    private UserRepository $userRepository;
    private EventDispatcherInterface $eventDispatcher;
    private DateTimeFactoryInterface $dateTimeFactory;

    public function __construct(
        Security                    $security,
        UserPasswordHasherInterface $hasher,
        UserRepository              $userRepository,
        EventDispatcherInterface    $eventDispatcher,
        DateTimeFactoryInterface    $dateTimeFactory
    ) {
        $this->security = $security;
        $this->hasher = $hasher;
        $this->userRepository = $userRepository;
        $this->eventDispatcher = $eventDispatcher;
        $this->dateTimeFactory = $dateTimeFactory;
    }

    public function changePassword(string $newPassword): void
    {
        /** @var User $account */
        $account = $this->security->getUser();
        $hashed = $this->hasher->hashPassword($account, $newPassword);

        $now = $this->dateTimeFactory->now();

        $account->changePassword($hashed, $now);
        $this->userRepository->add($account, true);

        $event = new UserPasswordChanged($account->getId(), $now);
        $this->eventDispatcher->dispatch($event);
    }
}
