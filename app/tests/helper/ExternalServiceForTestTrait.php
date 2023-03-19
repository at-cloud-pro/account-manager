<?php

declare(strict_types=1);

namespace App\Tests\helper;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;

/** @method getContainer() */
trait ExternalServiceForTestTrait
{
    public function getServiceByCanonicalName(string $canonicalName): ExternalService|null
    {
        /** @var \App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository $serviceRepository */
        $serviceRepository = $this->getContainer()->get(ExternalServiceRepository::class);

        return $serviceRepository->findOneBy(['canonicalName' => $canonicalName]);
    }

    public function getPreparedService(): ExternalService
    {
        $service = $this->getServiceByCanonicalName('mock_service_1');

        if (null === $service) {
            throw new \RuntimeException('Fixtures in test env are not loaded correctly, cannot retrieve service.');
        }

        return $service;
    }
}
