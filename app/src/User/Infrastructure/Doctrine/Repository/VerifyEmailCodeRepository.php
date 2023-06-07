<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Doctrine\Repository;

use App\User\Infrastructure\Doctrine\Entity\EmailConfirmation\VerifyEmailCode;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VerifyEmailCode>
 *
 * @method null|VerifyEmailCode find($id, $lockMode = null, $lockVersion = null)
 * @method null|VerifyEmailCode findOneBy(array $criteria, array $orderBy = null)
 * @method VerifyEmailCode[]    findAll()
 * @method VerifyEmailCode[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VerifyEmailCodeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VerifyEmailCode::class);
    }

    public function add(VerifyEmailCode $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }
}
