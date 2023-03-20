<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Repository;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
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
final class ExternalServiceRepository extends ServiceEntityRepository implements ExternalServiceStoreInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExternalService::class);
    }

    public function save(ExternalService $entity, bool $flush = false): void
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

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): ExternalServiceEnvironment|null
    {
        $service = $this->findOneBy(['canonicalName' => $canonicalName]);

        if (null === $service) {
            return null;
        }

        $serviceEnvironments = $service->getEnvironments();
        $matchingEnvs = $serviceEnvironments->filter(fn (ExternalServiceEnvironment $env) => $env->getName() === $environmentName);

        if (0 === $matchingEnvs->count()) {
            return null;
        }

        return $matchingEnvs->getValues()[0];
    }

    public function exists(string $canonicalName, string $environmentName): bool
    {
        $service = $this->findOneByCanonicalNameAndEnvironmentName($canonicalName, $environmentName);

        return $service instanceof ExternalServiceEnvironment;
    }
}
