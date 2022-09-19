<?php

declare(strict_types=1);

namespace App\Service\UserFactory;

use App\Entity\User;
use App\Service\DateTime\DateTimeFactory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

final class UserFactory implements UserFactoryInterface
{
    private readonly UserPasswordHasherInterface $hasher;
    private DateTimeFactory $timeFactory;

    public function __construct(UserPasswordHasherInterface $hasher, DateTimeFactory $timeFactory)
    {
        $this->hasher = $hasher;
        $this->timeFactory = $timeFactory;
    }

    /** @param string[] $roles */
    public function createNew(
        Uuid $id,
        string $name,
        string $email,
        string $plainPassword,
        array $roles = ['ROLE_USER'],
        UserRegistrationSource $source = UserRegistrationSource::FROM_APP_FIXTURES
    ): User {
        $user = new User();
        $user->setId($id);

        $user->setEmail($email);
        $user->setName($name);

        $hashedPassword = $this->hasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);
        
        $user->setRegistrationSource($source->value);

        $diff = array_diff($roles, User::AVAILABLE_ROLES);

        if (0 !== count($diff)) {
            throw new \RuntimeException('Attempted to create new account with not recognized role.');
        }

        $user->setRoles($roles);

        $now = $this->timeFactory->now();
        $user->setCreatedAt($now);

        return $user;
    }
}
