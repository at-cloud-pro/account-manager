<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Service;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Service:ServiceNavigation',
    template: 'components/navigation/service/ServiceNavigation.html.twig'
)]
final class ServiceNavigation
{
    public Service|null $service = null;
}
