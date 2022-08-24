<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Service;

final class ServiceRepository implements ServiceRepositoryInterface
{
    /** @var Service[] */
    private array $services;

    public function __construct()
    {
        $mockService = new Service(
            'Mock Service',
            'http://localhost',
            '/after_login',
            'dev',
        );

        $this->services[] = $mockService;
    }

    public function findOneByHost(string $host): Service|null
    {
        $filtered = array_filter($this->services, fn (Service $service) => $service->getHost() === $host);
        $matchingHost = array_values($filtered);

        if (0 === count($matchingHost)) {
            return null;
        }

        if (1 === count($matchingHost)) {
            return $matchingHost[0];
        }

        throw new \RuntimeException('More than one service for given host found.');
    }

    public function checkCallbackHostIsRegistered(string $host): bool
    {
        return $this->findOneByHost($host) instanceof Service;
    }
}
