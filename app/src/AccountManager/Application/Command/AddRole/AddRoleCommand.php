<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\AddRole;

use App\AccountManager\Domain\UserRole;
use Symfony\Component\Uid\Uuid;

final readonly class AddRoleCommand
{
    public Uuid $accountId;
    public UserRole $role;

    public function __construct(Uuid $accountId, UserRole $role)
    {
        $this->accountId = $accountId;
        $this->role = $role;
    }
}
