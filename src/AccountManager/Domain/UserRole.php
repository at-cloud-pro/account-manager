<?php

declare(strict_types=1);

namespace App\AccountManager\Domain;

enum UserRole: string
{
    public const string ROLE_USER = 'ROLE_USER';
    public const string ROLE_ADMIN = 'ROLE_ADMIN';
    public const string ROLE_ACCOUNT_FOR_REMOVAL = 'ROLE_ACCOUNT_FOR_REMOVAL';
    public const string ROLE_SERVICE_CREATOR = 'ROLE_SERVICE_CREATOR';
    public const string ROLE_LIMITLESS_SERVICE_CREATOR = 'ROLE_LIMITLESS_SERVICE_CREATOR';
    public const string ROLE_USER_MUST_CHANGE_PASSWORD = 'ROLE_USER_MUST_CHANGE_PASSWORD';

    public const array ROLES_AVAILABLE_DURING_CREATION = [self::ROLE_USER, self::ROLE_ADMIN];

    case User = self::ROLE_USER;

    case Administrator = self::ROLE_ADMIN;

    case UserToBeRemoved = self::ROLE_ACCOUNT_FOR_REMOVAL;

    case ServiceCreator = self::ROLE_SERVICE_CREATOR;

    case LimitlessServiceCreator = self::ROLE_LIMITLESS_SERVICE_CREATOR;

    case UserMustChangePassword = self::ROLE_USER_MUST_CHANGE_PASSWORD;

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
