<?php

declare(strict_types=1);

namespace App\User\UI\Twig\Component;

use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Account:ProfileCard',
    template: 'components/account/ProfileCard.html.twig'
)]
final class AccountProfileCard
{
    public Profile $profile;
}
