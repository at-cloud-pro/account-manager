<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Service;

final class ServiceFactory
{
    /** @return Service[] */
    public static function getHardcoded(): array
    {
        $mockService = new Service(
            'Mock Service',
            'mock_service',
            'http://localhost',
            '/after_login',
            'dev',
        );
        
        $sso = new Service(
            'Single Sign-On Admin',
            'sso',
            'http://localhost:48080',
            '/dashboard',
            'dev'
        );

        return [$mockService, $sso];
    }
}
