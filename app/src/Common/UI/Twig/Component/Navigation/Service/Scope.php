<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation\Service;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Service:Scope',
    template: 'components/navigation/service/Scope.html.twig'
)]
final class Scope
{
    public Service|null $service;
}
