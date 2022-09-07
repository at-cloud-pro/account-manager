<?php

declare(strict_types=1);

namespace App\Service\Callback\EnvironmentAwareService;

use App\Entity\ExternalServiceEnvironment;

final class EnvironmentAwareService implements EnvironmentAwareServiceInterface
{
    private string $serviceName;
    private ExternalServiceEnvironment $environment;

    public function __construct(string $serviceName, ExternalServiceEnvironment $environment)
    {
        $this->serviceName = $serviceName;
        $this->environment = $environment;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    public function getEnvironment(): ExternalServiceEnvironment
    {
        return $this->environment;
    }
}
