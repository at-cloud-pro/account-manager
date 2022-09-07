<?php

declare(strict_types=1);

namespace App\Repository;

use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;

interface ServiceRepositoryInterface
{
    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): EnvironmentAwareServiceInterface|null;

    public function exists(string $canonicalName, string $environmentName): bool;
}
