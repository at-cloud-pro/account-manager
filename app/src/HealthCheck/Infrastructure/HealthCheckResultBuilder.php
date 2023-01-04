<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure;

use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Result\AbstractResult;

final class HealthCheckResultBuilder
{
    private bool $isAppHealthy = true;

    /** @var AbstractResult[] */
    private array $report = [];

    public function applyCheckResult(AbstractResult $result): void
    {
        $this->isAppHealthy = $this->isAppHealthy && $result->isServiceHealthy;
        $this->report[] = $result;
    }

    public function build(): HealthCheckResult
    {
        return new HealthCheckResult($this->isAppHealthy, $this->report);
    }
}
