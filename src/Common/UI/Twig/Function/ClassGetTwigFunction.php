<?php

declare(strict_types=1);

namespace App\Common\UI\Twig\Function;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ClassGetTwigFunction extends AbstractExtension
{
    /** @return TwigFunction[] */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('get_class', 'get_class'),
        ];
    }
}
