<?php

declare(strict_types=1);

namespace App\User\Domain;

enum UserRole: string
{
    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_ADMIN = 'ROLE_ADMIN';
    public const ROLE_EMAIL_VERIFIED = 'ROLE_EMAIL_VERIFIED';
    public const ROLE_ACCOUNT_FOR_REMOVAL = 'ROLE_ACCOUNT_FOR_REMOVAL';
    public const ROLE_SERVICE_CREATOR = 'ROLE_SERVICE_CREATOR';
    public const ROLE_LIMITLESS_SERVICE_CREATOR = 'ROLE_LIMITLESS_SERVICE_CREATOR';

    public const ROLES_AVAILABLE_DURING_CREATION = [self::ROLE_USER, self::ROLE_ADMIN];

    case User = self::ROLE_USER;

    case Administrator = self::ROLE_ADMIN;

    case UserWithVerifiedEmail = self::ROLE_EMAIL_VERIFIED;

    case UserToBeRemoved = self::ROLE_ACCOUNT_FOR_REMOVAL;

    case ServiceCreator = self::ROLE_SERVICE_CREATOR;

    case LimitlessServiceCreator = self::ROLE_LIMITLESS_SERVICE_CREATOR;

    /**
     * @param string[] $rolesAsArrayOfStrings
     *
     * @return self[]
     */
    public static function fromStringArrayToCollection(array $rolesAsArrayOfStrings): array
    {
        $roles = [];

        foreach ($rolesAsArrayOfStrings as $each) {
            $roles[] = self::from($each);
        }

        return $roles;
    }
}
