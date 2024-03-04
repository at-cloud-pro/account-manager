<?php

declare(strict_types=1);

namespace App\HealthCheck\Domain\Registry;

use App\HealthCheck\Domain\Checker\CheckerInterface;
use Doctrine\Common\Collections\Collection;

interface CheckerRegistryInterface
{
    /** @return  Collection<CheckerInterface> */
    public function all(): Collection;
}
