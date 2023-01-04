<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Result;

abstract class AbstractResult
{
    public readonly string $checkerClassName;
    public readonly bool $isServiceHealthy;

    public function __construct(string $checkerClassName, bool $isServiceHealthy)
    {
        $this->checkerClassName = $this->parseClassName($checkerClassName);
        $this->isServiceHealthy = $isServiceHealthy;
    }

    private function parseClassName(string $fqcn): string
    {
        $elements = explode('\\', $fqcn);
        return end($elements);
    }
}
