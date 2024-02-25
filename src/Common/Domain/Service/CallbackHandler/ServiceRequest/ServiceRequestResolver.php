<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\ServiceRequest;

final class ServiceRequestResolver
{
    private const SERVICE_NAME_DELIMITER = '.';
    private const DEFAULT_ENVIRONMENT_NAME = 'prod';

    public static function fromString(string $parameter): ServiceRequest
    {
        $dotDetected = str_contains($parameter, self::SERVICE_NAME_DELIMITER);

        if (!$dotDetected) {
            return new ServiceRequest($parameter, self::DEFAULT_ENVIRONMENT_NAME);
        }

        [$serviceName, $environmentName] = explode(self::SERVICE_NAME_DELIMITER, $parameter);

        return new ServiceRequest($serviceName, $environmentName);
    }
}
