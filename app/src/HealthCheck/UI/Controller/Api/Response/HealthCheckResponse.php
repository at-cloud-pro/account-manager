<?php

declare(strict_types=1);

namespace App\HealthCheck\UI\Controller\Api\Response;

use App\HealthCheck\Domain\HealthCheckResult;
use App\HealthCheck\Domain\Result\AbstractResult;

final readonly class HealthCheckResponse
{
    public bool $isAppHealthy;

    /** @var ServiceStatusResponse[] */
    public iterable $services;

    public function __construct(bool $isAppHealthy, ServiceStatusResponse ...$serviceResponses)
    {
        $this->isAppHealthy = $isAppHealthy;
        $this->services = $serviceResponses;
    }

    public static function fromSummarizedResult(HealthCheckResult $result): self
    {
        $services = array_map(
            fn (AbstractResult $result) => ServiceStatusResponse::fromResult($result),
            $result->checkerResults->toArray()
        );

        return new self($result->isAppHealthy, ...$services);
    }
}
