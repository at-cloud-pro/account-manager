<?php

declare(strict_types=1);

namespace App\Tests\Unit\Health\Infrastructure\Checker;

use App\HealthCheck\Domain\Result\AbstractResult;
use App\HealthCheck\Infrastructure\Checker\AbstractChecker;

final class TestChecker extends AbstractChecker
{
    private readonly bool $isHealthy;

    public function __construct(bool $isHealthy)
    {
        $this->isHealthy = $isHealthy;
    }

    public function getCheckResult(): AbstractResult
    {
        return $this->isHealthy ? $this->success() : $this->fail();
    }
}
