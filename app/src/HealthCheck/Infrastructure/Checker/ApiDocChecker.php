<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Checker\CheckerInterface;

final class ApiDocChecker implements CheckerInterface
{
    public function getServiceName(): string
    {
        return 'API Doc page';
    }

    public function getCheckResult(): bool
    {
        return true;
    }
}
