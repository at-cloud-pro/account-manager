<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\UserFactory;

use App\AccountManager\Domain\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

final class UserFactory implements UserFactoryInterface
{
    private readonly UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    /** @param UserRole[] $roles */
    public function createNew(
        Uuid $id,
        string $name,
        string $email,
        string $plainPassword,
        array $roles,
        UserRegistrationSource $source
    ): User {
        $user = new User($id, $name, $email, $roles, $source);

        $hashedPassword = $this->hasher->hashPassword($user, $plainPassword);
        $user->changePassword($hashedPassword);

        return $user;
    }
}
