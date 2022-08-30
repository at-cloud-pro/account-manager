<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Entity\Environment;
use App\Entity\Service;

final class ServiceFactory
{
    /** @return Service[] */
    public static function getHardcoded(): array
    {
        $mockEnv1 = new Environment('dev', 'http://localhost', '/after_login');
        $mockEnv2 = new Environment('prod', 'http://mock.com', '/after_login');
        
        $mockServiceEnvs = [$mockEnv1, $mockEnv2];
        $mockService = new Service(
            'Mock Service',
            'mock_service',
            ...$mockServiceEnvs
        );

        $ssoDevEnv1 = new Environment('dev', 'http://localhost:48080', '/after_login');
        $ssoDevEnv2 = new Environment('stage', 'http://stage.domain.com', '/after_login');
        $ssoDevEnv3 = new Environment('prod', 'http://domain.com', '/after_login');

        $ssoEnvs = [$ssoDevEnv1, $ssoDevEnv2, $ssoDevEnv3];
        $sso = new Service(
            'Single Sign-On Admin',
            'sso',
            ...$ssoEnvs
        );

        return [$mockService, $sso];
    }
}
