<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Repository;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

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

    /** @return ExternalService[] */
    public function getAllByUserMemberOfBoard(User $user): array
    {
        $queryBuilder = $this->createQueryBuilder('es');
        $queryBuilder
            ->join('es.board', 'esb')
            ->join('esb.user', 'u')
            ->where('u.id = :user_id')
            ->setParameter('user_id', $user->getId()->toBinary())
        ;

        return $queryBuilder->getQuery()->getResult();
    }

    public function get(Uuid $id): ExternalService
    {
        $service = $this->find($id);

        if (null === $service) {
            throw new \RuntimeException('Service with given ID does not exist.');
        }

        return $service;
    }

    /** @return ExternalService[] */
    public function getAll(): array
    {
        return $this->findAll();
    }
}
