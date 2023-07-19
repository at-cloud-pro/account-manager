<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Twig\Component;

use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Service:EnvironmentCard',
    template: 'components/domain/service/ServiceEnvironmentCard.html.twig'
)]
final class ServiceEnvironmentCard
{
    public ServiceEnvironment $environment;
}
