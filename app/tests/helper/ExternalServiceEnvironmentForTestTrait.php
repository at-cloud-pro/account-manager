<?php

declare(strict_types=1);

namespace App\Tests\helper;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceEnvironmentRepository;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use Symfony\Component\Uid\Uuid;

/** @method getContainer() */
trait ExternalServiceEnvironmentForTestTrait
{
    public function getExternalServiceEnvironmentById(Uuid $id): ExternalServiceEnvironment|null
    {
        /** @var ExternalServiceEnvironmentRepository $serviceEnvironmentRepository */
        $serviceEnvironmentRepository = $this->getContainer()->get(ExternalServiceEnvironmentRepository::class);

        return $serviceEnvironmentRepository->find($id);
    }

    public function getPreparedExternalServiceEnvironment(): ExternalServiceEnvironment
    {
        /** @var ExternalServiceRepository $serviceEnvironmentRepository */
        $serviceEnvironmentRepository = $this->getContainer()->get(ExternalServiceRepository::class);

        $env = $serviceEnvironmentRepository->findOneByCanonicalNameAndEnvironmentName(
            'mock_service_1',
            'dev'
        );

        if (null === $env) {
            throw new \RuntimeException('Fixtures in test env are not loaded correctly, cannot retrieve environment.');
        }

        return $env;
    }
}
