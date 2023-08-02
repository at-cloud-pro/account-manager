<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Request;

use App\AccountManager\Domain\UserRole;

final class RequestRoleMapper
{
    /** @var array<string, UserRole> */
    private static array $roles = [
        'admin' => UserRole::Administrator,
        'create_service_once' => UserRole::ServiceCreator,
        'create_service_unlimited' => UserRole::LimitlessServiceCreator,
    ];

    public static function toEnum(string $roleName): UserRole
    {
        if (!array_key_exists($roleName, self::$roles)) {
            throw new \RuntimeException("The request role `{$roleName}` does not exist.");
        }

        return self::$roles[$roleName];
    }
}
