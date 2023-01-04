<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Result;

use App\HealthCheck\Domain\Checker\CheckerInterface;

abstract class AbstractResult
{
    public readonly string $checkerClassName;
    public readonly bool $isServiceHealthy;

    public function __construct(CheckerInterface $checker, bool $isServiceHealthy)
    {
        $this->checkerClassName = $this->parseClassName($checker);
        $this->isServiceHealthy = $isServiceHealthy;
    }

    private function parseClassName(CheckerInterface $checker): string
    {
        $reflection = new \ReflectionClass($checker);
                return $reflection->getShortName();
    }
}
