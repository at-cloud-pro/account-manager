<?php

namespace App\HealthCheck\Domain\Service;

use App\HealthCheck\Domain\HealthCheckResult;

interface HealthCheckServiceInterface
{
    public function check(): HealthCheckResult;
}
