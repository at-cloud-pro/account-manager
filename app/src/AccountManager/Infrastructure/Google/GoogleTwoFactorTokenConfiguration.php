<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Google;

use Scheb\TwoFactorBundle\Model\Totp\TotpConfiguration;

final class GoogleTwoFactorTokenConfiguration
{
    public const string ALGORITHM = TotpConfiguration::ALGORITHM_SHA1;
    public const int PERIOD = 30;
    public const int DIGITS = 6;

    private function __construct() {}
}
