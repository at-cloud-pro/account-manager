<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SettingsHeader
{
    public string $text;
    public bool $danger = false;
}
