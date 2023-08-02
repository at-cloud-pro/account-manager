<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\UserFactory;

enum UserRegistrationSource: string
{
    case CreatedByAdmin = 'from_admin_admission';

    case FromSelfRegistration = 'from_self_registration';

    case FromAppFixtures = 'from_app_fixtures';

    case InitialAccount = 'initial_account';
}
