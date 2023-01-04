<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Checker;

use App\HealthCheck\Domain\Result\AbstractResult;

interface CheckerInterface
{
    public function getCheckResult(): AbstractResult;
}
