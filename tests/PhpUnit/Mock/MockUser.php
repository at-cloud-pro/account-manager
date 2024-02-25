<?php

declare(strict_types=1);

namespace App\Tests\PhpUnit\Mock;

use App\AccountManager\Domain\UserRegistrationSource;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

final class MockUser extends User
{
    public function __construct(Uuid $id, string $name, string $email, array $roles, UserRegistrationSource $registrationSource)
    {
        parent::__construct($id, $name, $email, $roles, $registrationSource);
    }
}
