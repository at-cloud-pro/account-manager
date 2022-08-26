<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;
use App\Service\Impl\ServiceFactory;

final class ServiceRepository implements ServiceRepositoryInterface
{
    /** @var Service[] */
    private array $services;

    public function __construct()
    {
        $this->services = ServiceFactory::getHardcoded();
    }

    public function findOneByCanonicalName(string $canonicalName): Service|null
    {
        $filtered = array_filter($this->services, fn (Service $service) => $service->getCanonicalName() === $canonicalName);
        $matchingName = array_values($filtered);

        if (0 === count($matchingName)) {
            return null;
        }

        if (1 === count($matchingName)) {
            return $matchingName[0];
        }

        throw new \RuntimeException('More than one service for given canonical name found.');
    }

    public function checkServiceExistsByCanonicalName(string $canonicalName): bool
    {
        return $this->findOneByCanonicalName($canonicalName) instanceof Service;
    }
}
