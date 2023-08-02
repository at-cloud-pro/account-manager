<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\RemoveRole;

use App\AccountManager\Domain\UserRole;
use Symfony\Component\Uid\Uuid;

final readonly class RemoveRoleCommand
{
    public Uuid $userId;
    public UserRole $role;

    public function __construct(Uuid $userId, UserRole $role)
    {
        $this->userId = $userId;
        $this->role = $role;
    }
}
