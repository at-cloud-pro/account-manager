<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\UserPasswordChanger;

use App\AccountManager\Application\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class PasswordChanger implements PasswordChangerInterface
{
    private Security $security;
    private UserPasswordHasherInterface $hasher;
    private UserRepository $userRepository;
    private EventDispatcherInterface $eventDispatcher;

    public function __construct(
        Security $security,
        UserPasswordHasherInterface $hasher,
        UserRepository $userRepository,
        EventDispatcherInterface $eventDispatcher
    ) {
        $this->security = $security;
        $this->hasher = $hasher;
        $this->userRepository = $userRepository;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function changePassword(string $newPassword): void
    {
        /** @var User $account */
        $account = $this->security->getUser();
        $hashed = $this->hasher->hashPassword($account, $newPassword);

        $account->changePassword($hashed);
        $this->userRepository->add($account, true);

        $event = new UserPasswordWasChangedEvent($account->getId(), new \DateTimeImmutable());
        $this->eventDispatcher->dispatch($event);
    }
}
