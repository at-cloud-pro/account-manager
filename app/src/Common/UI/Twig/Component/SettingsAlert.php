<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SettingsAlert
{
    public string $text;
}
