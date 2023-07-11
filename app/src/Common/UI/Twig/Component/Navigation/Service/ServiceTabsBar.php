<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Service;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Service:ServiceTabsBar',
    template: 'components/navigation/service/ServiceTabsBar.html.twig'
)]
final class ServiceTabsBar
{
    public Service|null $service;
}
