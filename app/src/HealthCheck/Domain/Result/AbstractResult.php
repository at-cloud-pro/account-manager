<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Result;

abstract class AbstractResult
{
    public readonly string $checkerClassName;
    public readonly bool $isServiceHealthy;

    public function __construct(string $checkerClassName, bool $isServiceHealthy)
    {
        $this->checkerClassName = $checkerClassName;
        $this->isServiceHealthy = $isServiceHealthy;
    }
}
