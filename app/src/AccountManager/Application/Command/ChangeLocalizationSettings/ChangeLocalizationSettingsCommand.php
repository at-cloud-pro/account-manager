<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\ChangeLocalizationSettings;

use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Domain\UserCountry;
use Symfony\Component\Uid\Uuid;

final readonly class ChangeLocalizationSettingsCommand
{
    public Uuid $accountId;
    public UserCountry $country;
    public UserAppLanguage $appLanguage;

    public function __construct(Uuid $accountId, UserCountry $country, UserAppLanguage $appLanguage)
    {
        $this->accountId = $accountId;
        $this->country = $country;
        $this->appLanguage = $appLanguage;
    }
}
