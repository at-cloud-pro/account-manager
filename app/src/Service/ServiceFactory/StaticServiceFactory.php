<?php

declare(strict_types=1);

namespace App\Service\ServiceFactory;

use App\Entity\ExternalServiceEnvironment;
use App\Entity\MockService;

final class StaticServiceFactory
{
    /** @return MockService[] */
    public static function getHardcoded(): array
    {
        $mockEnv1 = new ExternalServiceEnvironment('dev', 'http://dev.mock-domain-1.com', '/mock-url-1');
        $mockEnv2 = new ExternalServiceEnvironment('prod', 'https://mock-domain-1.com', '/mock-url-2');

        $mockService1Envs = [$mockEnv1, $mockEnv2];
        $mockService1 = new MockService(
            'Mock MockService 1',
            'mock_service_1',
            ...$mockService1Envs
        );

        $ssoDevEnv1 = new ExternalServiceEnvironment('dev', 'http://localhost', '/mock-url-3');
        $ssoDevEnv2 = new ExternalServiceEnvironment('stage', 'http://stage.mock-domain-2.com', '/mock-url-4');
        $ssoDevEnv3 = new ExternalServiceEnvironment('prod', 'https://mock-domain-3.com', '/mock-url-5');

        $mockService2Envs = [$ssoDevEnv1, $ssoDevEnv2, $ssoDevEnv3];
        $mockService2 = new MockService(
            'Mock MockService 2',
            'mock_service_2',
            ...$mockService2Envs
        );

        return [$mockService1, $mockService2];
    }
}
