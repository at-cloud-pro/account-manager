<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Repository;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Service>
 *
 * @method null|Service find($id, $lockMode = null, $lockVersion = null)
 * @method null|Service findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]    findAll()
 * @method Service[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
final class ServiceRepository extends ServiceEntityRepository implements ServiceStoreInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Service::class);
    }

    public function save(Service $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Service $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): ServiceEnvironment|null
    {
        $service = $this->findOneBy(['canonicalName' => $canonicalName]);

        if (null === $service) {
            return null;
        }

        $serviceEnvironments = $service->getEnvironments();
        $matchingEnvs = $serviceEnvironments->filter(fn (ServiceEnvironment $env) => $env->getName() === $environmentName);

        if (0 === $matchingEnvs->count()) {
            return null;
        }

        return $matchingEnvs->getValues()[0];
    }

    /** @return Service[] */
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

    public function get(Uuid $id): Service
    {
        $service = $this->find($id);

        if (null === $service) {
            throw new \RuntimeException('Service with given ID does not exist.');
        }

        return $service;
    }

    /** @return Service[] */
    public function getAll(): array
    {
        return $this->findAll();
    }
}
