<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Account;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Account:Scope',
    template: 'components/navigation/account/Scope.html.twig'
)]
final class Scope
{
    public User|null $account;
}
