<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain;

use App\HealthCheck\Domain\Result\AbstractResult;

final class HealthCheckResult
{
    private bool $isAppHealthy;

    /** @var AbstractResult[] */
    private array $checkerResults;

    /** @param AbstractResult[] $checkerResults */
    public function __construct(bool $isAppHealthy, array $checkerResults)
    {
        $this->isAppHealthy = $isAppHealthy;
        $this->checkerResults = $checkerResults;
    }

    public function isAppHealthy(): bool
    {
        return $this->isAppHealthy;
    }

    /** @return AbstractResult[] */
    public function getCheckerResults(): array
    {
        return $this->checkerResults;
    }
}
