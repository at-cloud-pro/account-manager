<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Repository;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceRole>
 *
 * @method null|ServiceRole find($id, $lockMode = null, $lockVersion = null)
 * @method null|ServiceRole findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]        findAll()
 * @method Service[]        findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
final class ServiceRoleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceRole::class);
    }
}
