<?php

declare(strict_types=1);

namespace App\User\Domain\Service\UserFactory;

use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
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
