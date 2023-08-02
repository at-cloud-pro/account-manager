<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Twig\Component;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Service:ProfileCard',
    template: 'components/domain/service/ServiceProfileCard.html.twig'
)]
final class ServiceProfileCard
{
    public Profile $profile;
}
