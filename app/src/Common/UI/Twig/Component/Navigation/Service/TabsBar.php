<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Service;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Service:TabsBar',
    template: 'components/navigation/service/TabsBar.html.twig'
)]
final class TabsBar
{
    public Service|null $service;
}
