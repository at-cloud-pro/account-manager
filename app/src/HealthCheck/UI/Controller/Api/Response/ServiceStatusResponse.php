<?php

declare(strict_types=1);

namespace App\HealthCheck\UI\Controller\Api\Response;

use App\HealthCheck\Domain\Result\AbstractResult;
use OpenApi\Attributes as OA;

final class ServiceStatusResponse
{
    #[OA\Property(description: 'Used Checker name', type: 'string')]
    public readonly string $name;

    #[OA\Property(description: 'Reported checker status', type: 'string{"UP"|"DOWN"}', enum: ['UP', 'DOWN'] )]
    public readonly string $status;
    public readonly \DateTimeImmutable $lastCheckedAt;

    public function __construct(string $name, string $status)
    {
        $this->name = $name;
        $this->status = $status;

        $this->lastCheckedAt = new \DateTimeImmutable('now');
    }

    public static function fromResult(AbstractResult $result): self
    {
        $status = $result->isServiceHealthy ? 'UP' : 'DOWN';

        return new self($result->checkerClassName, $status);
    }
}
