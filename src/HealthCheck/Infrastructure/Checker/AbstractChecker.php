<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Checker;

use App\HealthCheck\Domain\Checker\CheckerInterface;
use App\HealthCheck\Domain\Result;

abstract class AbstractChecker implements CheckerInterface
{
    protected function fail(): Result\FailureResult
    {
        return new Result\FailureResult($this);
    }

    protected function success(): Result\SuccessResult
    {
        return new Result\SuccessResult($this);
    }
}
