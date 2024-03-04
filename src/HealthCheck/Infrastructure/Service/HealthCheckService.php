<?php

declare(strict_types=1);

namespace App\HealthCheck\Infrastructure\Service;

use App\HealthCheck\Domain\Checker\CheckerInterface;
use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Service\HealthCheckServiceInterface;
use App\HealthCheck\Infrastructure\HealthCheckResultBuilder;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

final class HealthCheckService implements HealthCheckServiceInterface
{
    private readonly Collection $checkers;

    public function __construct(CheckerInterface ...$checkers)
    {
        $this->checkers = new ArrayCollection($checkers);
    }

    public function getSummarizedResult(): HealthCheckResult
    {
        $resultBuilder = new HealthCheckResultBuilder();

        foreach ($this->checkers as $checker) {
            $resultBuilder->applyCheckResult($checker->getCheckResult());
        }

        return $resultBuilder->buildSummarizedResult();
    }
}
