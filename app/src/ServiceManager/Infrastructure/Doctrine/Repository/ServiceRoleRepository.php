<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Repository;

use App\ServiceManager\Domain\Store\ServiceRoleStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use App\ServiceManager\Infrastructure\Exception\ServiceRoleEntityException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<ServiceRole>
 *
 * @method null|ServiceRole find($id, $lockMode = null, $lockVersion = null)
 * @method null|ServiceRole findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]        findAll()
 * @method Service[]        findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
final class ServiceRoleRepository extends ServiceEntityRepository implements ServiceRoleStoreInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceRole::class);
    }

    /** @throws ServiceRoleEntityException */
    public function get(Uuid $id): ServiceRole
    {
        $role = $this->find($id);

        if (null === $role) {
            throw ServiceRoleEntityException::notExists($id);
        }

        return $role;
    }

    public function save(ServiceRole $role): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->persist($role);
    }

    public function remove(ServiceRole $role): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->remove($role);
    }
}
