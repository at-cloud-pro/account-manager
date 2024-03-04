<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Repository;

use App\ServiceManager\Domain\Store\ServiceBoardStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use App\ServiceManager\Infrastructure\Exception\ServiceBoardEntityException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<ServiceBoard>
 *
 * @method null|ServiceBoard find($id, $lockMode = null, $lockVersion = null)
 * @method null|ServiceBoard findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]         findAll()
 * @method Service[]         findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
final class ServiceBoardRepository extends ServiceEntityRepository implements ServiceBoardStoreInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceBoard::class);
    }

    public function get(Uuid $id): ServiceBoard
    {
        $board = $this->find($id);

        if (null === $board) {
            throw ServiceBoardEntityException::notExists($id);
        }

        return $board;
    }

    public function save(ServiceBoard $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ServiceBoard $serviceBoard, bool $flush = false): void
    {
        $this->getEntityManager()->remove($serviceBoard);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
