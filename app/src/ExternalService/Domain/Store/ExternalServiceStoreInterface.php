<?php

declare(strict_types=1);

namespace App\ExternalService\Domain\Store;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;

interface ExternalServiceStoreInterface
{
    public function save(ExternalService $entity, bool $flush = false): void;

    public function remove(ExternalService $entity, bool $flush = false): void;

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): ExternalServiceEnvironment|null;
}
