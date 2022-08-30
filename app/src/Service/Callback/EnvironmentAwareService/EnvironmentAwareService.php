<?php

declare(strict_types=1);

namespace App\Service\Callback\EnvironmentAwareService;

use App\Entity\Environment;

final class EnvironmentAwareService implements EnvironmentAwareServiceInterface
{
    private string $serviceName;
    private Environment $environment;

    public function __construct(string $serviceName, Environment $environment)
    {
        $this->serviceName = $serviceName;
        $this->environment = $environment;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    public function getEnvironment(): Environment
    {
        return $this->environment;
    }
}
