<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;

interface ServiceRepositoryInterface
{
    /** @return Service[] */
    public function findAll(): array;

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): EnvironmentAwareServiceInterface|null;

    public function exists(string $canonicalName, string $environmentName): bool;
}
