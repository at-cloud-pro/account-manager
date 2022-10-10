<?php

declare(strict_types=1);

namespace App\User\Domain\Service\UserFactory;

enum UserRegistrationSource: string
{
    case FROM_ADMIN_ADMISSION = 'from_admin_admission';

    case FROM_SELF_REGISTRATION = 'from_self_registration';

    case FROM_APP_FIXTURES = 'from_app_fixtures';

    case INITIAL_ACCOUNT = 'initial_account';
}
