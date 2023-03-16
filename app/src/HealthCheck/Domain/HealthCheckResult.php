<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain;

use App\HealthCheck\Domain\Result\AbstractResult;
use Doctrine\Common\Collections\Collection;

final class HealthCheckResult
{
    public readonly bool $isAppHealthy;

    /** @var Collection<AbstractResult> */
    public readonly Collection $checkerResults;

    /**
     * @param Collection<AbstractResult> $checkerResults
     */
    public function __construct(bool $isAppHealthy, Collection $checkerResults)
    {
        $this->isAppHealthy = $isAppHealthy;
        $this->checkerResults = $checkerResults;
    }
}
