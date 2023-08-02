<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Repository;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Request\Pagination;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method null|User find($id, $lockMode = null, $lockVersion = null)
 * @method null|User findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface, UserStoreInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function exists(Uuid $userId): bool
    {
        return 1 === $this->count(['id' => $userId]);
    }

    public function add(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(User $user, bool $flush = true): void
    {
        $this->getEntityManager()->remove($user);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', \get_class($user)));
        }

        $user->changePassword($newHashedPassword);

        $this->add($user, true);
    }

    public function get(Uuid $id): User
    {
        $possibleUser = $this->find($id);

        if (null === $possibleUser) {
            throw new \RuntimeException();
        }

        return $possibleUser;
    }

    public function store(User $user): void
    {
        $this->add($user, true);
    }

    public function getByEmail(string $email): User
    {
        $user = $this->findOneBy(['email' => $email]);

        if (null === $user) {
            throw new \RuntimeException();
        }

        return $user;
    }

    /** @return User[] */
    public function getAllPaginated(Pagination $pagination): array
    {
        $queryBuilder = $this->createQueryBuilder('user');
        $queryBuilder
            ->setFirstResult($pagination->offset)
            ->setMaxResults($pagination->amount)
        ;

        return $queryBuilder
            ->getQuery()
            ->getResult()
        ;
    }

    public function getTotal(): int
    {
        return $this->count([]);
    }
}
