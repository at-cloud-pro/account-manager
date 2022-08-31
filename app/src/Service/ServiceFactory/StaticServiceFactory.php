<?php

declare(strict_types=1);

namespace App\Service\ServiceFactory;

use App\Entity\Environment;
use App\Entity\Service;

final class StaticServiceFactory
{
    /** @return Service[] */
    public static function getHardcoded(): array
    {
        $mockEnv1 = new Environment('dev', 'http://dev.mock-domain-1.com', '/mock-url-1');
        $mockEnv2 = new Environment('prod', 'https://mock-domain-1.com', '/mock-url-2');

        $mockService1Envs = [$mockEnv1, $mockEnv2];
        $mockService1 = new Service(
            'Mock Service 1',
            'mock_service_1',
            ...$mockService1Envs
        );

        $ssoDevEnv1 = new Environment('dev', 'http://localhost', '/mock-url-3');
        $ssoDevEnv2 = new Environment('stage', 'http://stage.mock-domain-2.com', '/mock-url-4');
        $ssoDevEnv3 = new Environment('prod', 'https://mock-domain-3.com', '/mock-url-5');

        $mockService2Envs = [$ssoDevEnv1, $ssoDevEnv2, $ssoDevEnv3];
        $mockService2 = new Service(
            'Mock Service 2',
            'mock_service_2',
            ...$mockService2Envs
        );

        return [$mockService1, $mockService2];
    }
}
