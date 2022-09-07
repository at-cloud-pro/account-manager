<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ExternalService;
use App\Entity\ExternalServiceEnvironment;
use App\Entity\MockService;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareService;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExternalService>
 *
 * @method null|ExternalService find($id, $lockMode = null, $lockVersion = null)
 * @method null|ExternalService findOneBy(array $criteria, array $orderBy = null)
 * @method ExternalService[]    findAll()
 * @method ExternalService[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ExternalServiceRepository extends ServiceEntityRepository implements ServiceRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExternalService::class);
    }

    public function add(ExternalService $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ExternalService $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): EnvironmentAwareServiceInterface|null
    {
        $filtered = array_filter($this->services, fn (MockService $service) => $service->getCanonicalName() === $canonicalName);
        $matchingName = array_values($filtered);

        if (0 === count($matchingName)) {
            return null;
        }

        if (1 !== count($matchingName)) {
            throw new \RuntimeException('More than one service for given canonical name found.');
        }

        $service = $matchingName[0];
        $environment = $service->getEnvironmentByName($environmentName);

        if (!$environment instanceof ExternalServiceEnvironment) {
            return null;
        }

        return new EnvironmentAwareService($service->getName(), $environment);
    }

    public function exists(string $canonicalName, string $environmentName): bool
    {
        $service = $this->findOneByCanonicalNameAndEnvironmentName($canonicalName, $environmentName);

        return $service instanceof EnvironmentAwareServiceInterface;
    }
}
