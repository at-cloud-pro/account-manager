<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Session;

final class FlashMessages
{
    public const string TWO_FACTOR_AUTHENTICATION_ENABLED = 'flashes.account_manager.2fa_enabled';
    public const string TWO_FACTOR_AUTHENTICATION_DISABLED = 'flashes.account_manager.2fa_disabled';

    private function __construct() {}
}
