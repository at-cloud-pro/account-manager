<?php

declare(strict_types=1);

namespace App\User\Domain\Service\UserFactory;

use App\Common\Domain\Service\DateTime\DateTimeFactory;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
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
        $now = $this->timeFactory->now();

        $user = new User();
        $user->setId($id);

        $user->setEmail($email);
        $user->setName($name);

        $hashedPassword = $this->hasher->hashPassword($user, $plainPassword);
        $user->changePassword($hashedPassword);

        $user->setRegistrationSource($source->value);

        $diff = array_diff($roles, UserRole::ROLES_AVAILABLE_DURING_CREATION);

        if (0 !== count($diff)) {
            throw new \RuntimeException('Attempted to create new account with not recognized role.');
        }

        $user->setRoles($roles);
        $user->setCreatedAt($now);

        return $user;
    }
}
