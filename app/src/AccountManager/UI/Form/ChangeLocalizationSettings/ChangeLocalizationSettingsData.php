<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Form\ChangeLocalizationSettings;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;

final class ChangeLocalizationSettingsData
{
    public string $language;
    public string $country;

    public function __construct(string $language, string $country)
    {
        $this->language = $language;
        $this->country = $country;
    }

    public static function fromUser(User $user): self
    {
        return new self($user->getAppLanguage()->value, $user->getCountry()->value);
    }
}
