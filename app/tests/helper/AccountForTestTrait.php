<?php

declare(strict_types=1);

namespace App\Tests\helper;

use App\Entity\User;
use App\Repository\UserRepository;

/** @method getContainer() */
trait AccountForTestTrait
{
    public function getAuthUserByEmail(string $email): User|null
    {
        $userRepository = $this->getContainer()->get(UserRepository::class);

        return $userRepository->findOneByEmail($email);
    }

    public function getApplicationBaseUser(): User
    {
        $user = $this->getAuthUserByEmail('alice.doe@example.com');

        if (null === $user) {
            throw new \RuntimeException('Fixtures in test env are not loaded correctly, cannot retrieve user.');
        }

        return $user;
    }

    public function getApplicationAdminUser(): User
    {
        $user = $this->getAuthUserByEmail('john.doe@example.com');

        if (null === $user) {
            throw new \RuntimeException('Fixtures in test env are not loaded correctly, cannot retrieve user.');
        }

        return $user;
    }
}
