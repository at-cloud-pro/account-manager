<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;

interface ServiceRepositoryInterface
{
    public function findOneByHost(string $host): Service|null;

    public function checkCallbackHostIsRegistered(string $host): bool;
}
