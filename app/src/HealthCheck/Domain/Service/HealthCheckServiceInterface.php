<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Service;

use App\HealthCheck\Domain\HealthCheckResult;

interface HealthCheckServiceInterface
{
    public function getSummarizedResult(): HealthCheckResult;
}
