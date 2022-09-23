<?php

declare(strict_types=1);

namespace App\Service\UserPasswordChanger;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Security;

final class CurrentUserPasswordChanger implements CurrentUserPasswordChangerInterface
{
    private Security $security;
    private UserPasswordHasherInterface $hasher;
    private UserRepository $userRepository;

    public function __construct(Security $security, UserPasswordHasherInterface $hasher, UserRepository $userRepository)
    {
        $this->security = $security;
        $this->hasher = $hasher;
        $this->userRepository = $userRepository;
    }

    public function changePassword(string $newPassword): void
    {
        /** @var User $account */
        $account = $this->security->getUser();
        $hashed = $this->hasher->hashPassword($account, $newPassword);
        $account->setPassword($hashed);

        $this->userRepository->add($account, true);
    }
}
