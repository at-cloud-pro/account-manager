<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;

interface ServiceRepositoryInterface
{
    public function findOneByCanonicalName(string $canonicalName): Service|null;

    public function checkServiceExistsByCanonicalName(string $canonicalName): bool;
}
