<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Analytics;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Analytics:PiwikProAnalytics',
    template: 'components/analytics/PiwikProAnalytics.html.twig'
)]
final class PiwikProAnalytics
{
    public bool $shouldRunAnalytics;
}
