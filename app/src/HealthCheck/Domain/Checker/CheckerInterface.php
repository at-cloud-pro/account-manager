<?php

namespace App\HealthCheck\Domain\Checker;

use App\HealthCheck\Domain\HealthCheckResult;

interface CheckerInterface
{
    public function getServiceName(): string;

    public function getCheckResult(): bool;
}
