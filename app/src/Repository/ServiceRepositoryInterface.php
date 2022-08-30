<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;

interface ServiceRepositoryInterface
{
    /** @return Service[] */
    public function findAll(): array;

    public function findOneByCanonicalName(string $canonicalName): Service|null;

    public function checkServiceExistsByCanonicalName(string $canonicalName): bool;
}
