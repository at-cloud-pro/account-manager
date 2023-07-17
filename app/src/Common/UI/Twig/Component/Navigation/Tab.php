<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component\Navigation;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'Navigation:Tab',
    template: 'components/navigation/Tab.html.twig'
)]
final class Tab
{
    public string $icon;
    public string $url;
    public string $text;

    /** @var string[] */
    public array $highlightRoutes;
}
