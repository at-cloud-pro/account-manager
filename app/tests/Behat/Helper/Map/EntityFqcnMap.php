<?php

declare(strict_types=1);

namespace App\Tests\Behat\Helper\Map;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\User\Infrastructure\Doctrine\Entity\User\User;

class EntityFqcnMap
{
    private static array $entities = [
        'Profile' => Profile::class,
        'User' => User::class,
        'ExternalService' => ExternalService::class,
        'ExternalServiceEnvironment' => ExternalServiceEnvironment::class,
    ];

    public static function getByName(string $name): string
    {
        return self::$entities[$name];
    }
}
