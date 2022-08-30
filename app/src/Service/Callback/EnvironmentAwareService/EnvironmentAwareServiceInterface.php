<?php

declare(strict_types=1);

namespace App\Service\Callback\EnvironmentAwareService;

use App\Entity\Environment;

interface EnvironmentAwareServiceInterface
{
    public function getServiceName(): string;

    public function getEnvironment(): Environment;
}
