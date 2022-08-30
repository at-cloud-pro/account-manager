<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Environment;
use App\Entity\Service;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareService;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;
use App\Service\ServiceFactory\StaticServiceFactory;

final class MockServiceRepository implements ServiceRepositoryInterface
{
    /** @var Service[] */
    private array $services;

    public function __construct()
    {
        $this->services = StaticServiceFactory::getHardcoded();
    }

    public function findAll(): array
    {
        return $this->services;
    }

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): EnvironmentAwareServiceInterface|null
    {
        $filtered = array_filter($this->services, fn (Service $service) => $service->getCanonicalName() === $canonicalName);
        $matchingName = array_values($filtered);

        if (0 === count($matchingName)) {
            return null;
        }

        if (1 !== count($matchingName)) {
            throw new \RuntimeException('More than one service for given canonical name found.');
        }

        $service = $matchingName[0];
        $environment = $service->getEnvironmentByName($environmentName);

        if (!$environment instanceof Environment) {
            return null;
        }

        return new EnvironmentAwareService($service->getName(), $environment);
    }

    public function exists(string $canonicalName, string $environmentName): bool
    {
        return $this->findOneByCanonicalNameAndEnvironmentName($canonicalName, $environmentName) instanceof EnvironmentAwareService;
    }
}
