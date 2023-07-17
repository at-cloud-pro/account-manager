<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Service;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Service:Navigation',
    template: 'components/navigation/service/Navigation.html.twig'
)]
final class Navigation
{
    public Service|null $service = null;
}
