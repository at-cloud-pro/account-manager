<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Repository;

use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceEnvironment>
 *
 * @method null|ServiceEnvironment find($id, $lockMode = null, $lockVersion = null)
 * @method null|ServiceEnvironment findOneBy(array $criteria, array $orderBy = null)
 * @method ServiceEnvironment[]    findAll()
 * @method ServiceEnvironment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ServiceEnvironmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceEnvironment::class);
    }

    public function add(ServiceEnvironment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ServiceEnvironment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
