<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Checker\CheckerInterface;

final class AppChecker implements CheckerInterface
{
    public function getServiceName(): string
    {
        return 'App homepage';
    }

    public function getCheckResult(): bool
    {
        return true;
    }
}
