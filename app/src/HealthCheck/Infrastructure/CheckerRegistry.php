<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure;

use App\HealthCheck\Domain\Checker\CheckerInterface;

final class CheckerRegistry
{
    /** @var CheckerInterface[] */
    private readonly iterable $checkers;

    public function __construct(CheckerInterface ...$checkers)
    {
        $this->checkers = $checkers;
    }

    /** @return  CheckerInterface[] */
    public function all(): iterable
    {
        return $this->checkers;
    }
}
