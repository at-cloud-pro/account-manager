<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure;

use App\HealthCheck\Domain\HealthCheckResult;

final class HealthCheckResultBuilder
{
    private bool $isAppHealthy = true;
    private array $report = [];

    public function report(bool $isServiceHealthy, string $serviceName): void
    {
        $this->isAppHealthy = $this->isAppHealthy && $isServiceHealthy;
        $this->report[$serviceName] = $isServiceHealthy;
    }

    public function build(): HealthCheckResult
    {
        return new HealthCheckResult($this->isAppHealthy, $this->report);
    }
}
