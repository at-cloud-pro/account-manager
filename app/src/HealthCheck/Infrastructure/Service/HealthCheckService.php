<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Service;

use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Service\HealthCheckServiceInterface;
use App\HealthCheck\Infrastructure\CheckerRegistry;
use App\HealthCheck\Infrastructure\HealthCheckResultBuilder;

final class HealthCheckService implements HealthCheckServiceInterface
{
    private readonly CheckerRegistry $registry;

    public function __construct(CheckerRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function check(): HealthCheckResult
    {
        $resultBuilder = new HealthCheckResultBuilder();

        foreach ($this->registry->all() as $checker) {
            $resultBuilder->report($checker->getCheckResult(), $checker->getServiceName());
        }

        return $resultBuilder->build();
    }
}
