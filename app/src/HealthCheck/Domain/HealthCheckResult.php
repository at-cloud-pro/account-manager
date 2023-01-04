<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain;

final class HealthCheckResult
{
    private bool $isAppHealthy;
    private array $report;

    public function __construct(bool $isAppHealthy, array $report)
    {
        $this->isAppHealthy = $isAppHealthy;
        $this->report = $report;
    }
    public function isAppHealthy(): bool
    {
        return $this->isAppHealthy;
    }

    /** @return <string, bool> */
    public function getReport(): array
    {
        return $this->report;
    }
}
