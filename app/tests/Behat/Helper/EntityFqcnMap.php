<?php

declare(strict_types=1);

namespace App\Tests\Behat\Helper;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceBoard;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\Profile\Infrastructure\Doctrine\Entity\Profile;
use App\User\Infrastructure\Doctrine\Entity\User\User;

class EntityFqcnMap
{
    /** @var array<string, class-string> */
    private static array $entities = [
        'Profile' => Profile::class,
        'User' => User::class,
        'ExternalService' => ExternalService::class,
        'ExternalServiceEnvironment' => ExternalServiceEnvironment::class,
        'ExternalServiceBoard' => ExternalServiceBoard::class,
    ];

    /** @return class-string */
    public static function getByName(string $name): string
    {
        return self::$entities[$name];
    }
}
