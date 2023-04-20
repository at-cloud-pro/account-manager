<?php

declare(strict_types=1);

namespace App\User\Domain\Exception;

use App\User\Domain\UserRole;

final class RoleRuleException extends \DomainException
{
    public static function userOwningRoleCannotHaveAddedRole(UserRole $owningRole, UserRole $addedRole): self
    {
        $message = sprintf(
            'User with role `%s` cannot have role `%s`.',
            $owningRole->value,
            $addedRole->value
        );

        return new self($message);
    }
}
