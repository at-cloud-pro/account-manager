<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\UserFactory;

use App\AccountManager\Domain\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

interface UserFactoryInterface
{
    /** @param UserRole[] $roles */
    public function createNew(
        Uuid $id,
        string $name,
        string $email,
        string $plainPassword,
        array $roles,
        UserRegistrationSource $source
    ): User;
}
