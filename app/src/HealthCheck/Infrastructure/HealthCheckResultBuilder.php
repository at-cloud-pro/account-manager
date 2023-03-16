<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure;

use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Result\AbstractResult;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

final class HealthCheckResultBuilder
{
    private bool $isAppHealthy = true;

    /** @var Collection<AbstractResult> */
    private Collection $report;

    public function __construct()
    {
        $this->report = new ArrayCollection();
    }

    public function applyCheckResult(AbstractResult $result): void
    {
        $this->isAppHealthy = $this->isAppHealthy && $result->isServiceHealthy;
        $this->report->add($result);
    }

    public function buildSummarizedResult(): HealthCheckResult
    {
        return new HealthCheckResult($this->isAppHealthy, $this->report);
    }
}
