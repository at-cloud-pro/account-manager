<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Account;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Account:TabsBar',
    template: 'components/navigation/account/TabsBar.html.twig'
)]
final class TabsBar
{
    public User|null $account;
}
