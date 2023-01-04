<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Checker\CheckerInterface;
use App\HealthCheck\Domain\HealthCheckResult;

final class DbalChecker implements CheckerInterface
{
    public function getServiceName(): string
    {
        return 'Database via Doctrine';
    }

    public function getCheckResult(): bool
    {
        return true;
    }
}
