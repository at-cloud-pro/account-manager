<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Repository;

use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ConfirmEmailCode>
 *
 * @method null|ConfirmEmailCode find($id, $lockMode = null, $lockVersion = null)
 * @method null|ConfirmEmailCode findOneBy(array $criteria, array $orderBy = null)
 * @method ConfirmEmailCode[]    findAll()
 * @method ConfirmEmailCode[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ConfirmEmailCodeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConfirmEmailCode::class);
    }

    public function add(ConfirmEmailCode $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }
}
