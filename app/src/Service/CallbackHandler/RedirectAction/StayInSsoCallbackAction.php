<?php

declare(strict_types=1);

namespace App\Service\CallbackHandler\RedirectAction;

final class StayInSsoCallbackAction implements CallbackActionInterface
{
    public function getRedirectRoute(): string
    {
        return 'app.dashboard.show_my_account';
    }
}
