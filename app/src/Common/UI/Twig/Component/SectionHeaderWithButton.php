<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Component;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SectionHeaderWithButton
{
    public string $text;
    public bool $danger = false;
    public string $buttonUrl;
    public string $buttonText;
}
