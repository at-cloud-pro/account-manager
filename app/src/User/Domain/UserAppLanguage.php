<?php

declare(strict_types=1);

namespace App\User\Domain;

enum UserAppLanguage: string
{
    case English = 'en';

    case Polish = 'pl';

    public static function default(): self
    {
        return UserAppLanguage::English;
    }
}
