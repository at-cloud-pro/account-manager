<?php

declare(strict_types=1);

namespace App\Service\Callback\RedirectAction;

final class StayInSsoCallbackAction implements CallbackActionInterface
{
    public function getRedirectRoute(): string
    {
        return 'app.dashboard.show_account_list';
    }
}
