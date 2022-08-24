<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Service;

final class ServiceFactory
{
    /** @return Service[] */
    public static function getHardcoded(): array
    {
        $localhost = new Service(
            'Mock Service',
            'localhost',
            'http://localhost',
            '/after_login',
            'dev',
        );

        return [$localhost];
    }
}
