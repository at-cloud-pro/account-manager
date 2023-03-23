<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Repository;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExternalServiceEnvironment>
 *
 * @method null|ExternalServiceEnvironment find($id, $lockMode = null, $lockVersion = null)
 * @method null|ExternalServiceEnvironment findOneBy(array $criteria, array $orderBy = null)
 * @method ExternalServiceEnvironment[]    findAll()
 * @method ExternalServiceEnvironment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ExternalServiceEnvironmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExternalServiceEnvironment::class);
    }

    public function add(ExternalServiceEnvironment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ExternalServiceEnvironment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
