<?php

declare(strict_types=1);

namespace App\HealthCheck\UI\Controller\Api\Response;

use App\HealthCheck\Domain\Result\AbstractResult;

final class ServiceStatusResponse
{
    public readonly string $name;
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
