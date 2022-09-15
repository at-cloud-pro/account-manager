<?php

declare(strict_types=1);

namespace App\Tests\helper;

use App\Entity\ExternalService;
use App\Entity\User;
use App\Repository\ExternalServiceRepository;
use App\Repository\UserRepository;

/** @method getContainer() */
trait ServiceForTestTrait
{
    public function getServiceByCanonicalName(string $canonicalName): ExternalService|null
    {
        /** @var ExternalServiceRepository $serviceRepository */
        $serviceRepository = $this->getContainer()->get(ExternalServiceRepository::class);

        return $serviceRepository->findOneBy(['canonicalName' => $canonicalName]);
    }

    public function getServiceWithPreparedEnvironments(): ExternalService
    {
        $service = $this->getServiceByCanonicalName('mock_service_1');

        if (null === $service) {
            throw new \RuntimeException('Fixtures in test env are not loaded correctly, cannot retrieve service.');
        }

        return $service;
    }
}
