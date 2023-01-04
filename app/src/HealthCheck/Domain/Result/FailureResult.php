<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Result;

use App\HealthCheck\Domain\Checker\CheckerInterface;

final class FailureResult extends AbstractResult
{
    public function __construct(CheckerInterface $checker)
    {
        parent::__construct($checker::class, false);
    }
}
