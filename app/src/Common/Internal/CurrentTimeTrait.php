<?php

declare(strict_types=1);

namespace App\Common\Internal;

trait CurrentTimeTrait
{
    public function getCurrentTime(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }
}
