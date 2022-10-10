<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\ServiceRequest;

final class ServiceRequest
{
    public readonly string $serviceName;
    public readonly string  $environmentName;

    public function __construct(string $serviceName, string $environmentName)
    {
        $this->serviceName = $serviceName;
        $this->environmentName = $environmentName;
    }
}
