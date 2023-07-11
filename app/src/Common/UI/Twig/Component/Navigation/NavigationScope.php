<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Scope',
    template: 'components/navigation/Scope.html.twig'
)]
final class NavigationScope
{
    public Service|null $service;
}
