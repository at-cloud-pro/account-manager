<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Account;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Account:Navigation',
    template: 'components/navigation/account/Navigation.html.twig'
)]
final class Navigation
{
    public User|null $account = null;
}
