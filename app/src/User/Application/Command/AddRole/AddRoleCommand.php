<?php

declare(strict_types=1);

namespace App\User\Application\Command\AddRole;

use App\User\Domain\UserRole;
use Symfony\Component\Uid\Uuid;

final readonly class AddRoleCommand
{
    public Uuid $userId;
    public UserRole $role;

    public function __construct(Uuid $userId, UserRole $role)
    {
        $this->userId = $userId;
        $this->role = $role;
    }
}
