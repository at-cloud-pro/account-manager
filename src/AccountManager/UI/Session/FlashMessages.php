<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Session;

final class FlashMessages
{
    public const string TWO_FACTOR_AUTHENTICATION_ENABLED = 'flashes.account_manager.2fa_enabled';
    public const string TWO_FACTOR_AUTHENTICATION_DISABLED = 'flashes.account_manager.2fa_disabled';
    public const string PASSWORD_CHANGED = 'flashes.account_manager.password_changed';
    public const string TRUSTED_DEVICE_FORGOTTEN = 'flashes.account_manager.trusted_device_forgotten';

    private function __construct() {}
}
