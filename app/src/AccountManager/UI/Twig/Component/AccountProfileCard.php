<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Twig\Component;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Account:ProfileCard',
    template: 'components/domain/account/AccountProfileCard.html.twig'
)]
final class AccountProfileCard
{
    public Profile $profile;
}
