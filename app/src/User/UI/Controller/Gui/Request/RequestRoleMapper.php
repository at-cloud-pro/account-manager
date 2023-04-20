<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Request;

use App\User\Domain\UserRole;

final class RequestRoleMapper
{
    /** @var array<string, UserRole> */
    private static array $roles = [
        'admin' => UserRole::Administrator,
    ];

    public static function toEnum(string $roleName): UserRole
    {
        if (!array_key_exists($roleName, self::$roles)) {
            throw new \RuntimeException("The request role `{$roleName}` does not exist.");
        }

        return self::$roles[$roleName];
    }
}
