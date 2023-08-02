<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Store;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Component\Uid\Uuid;

/**
 * @method null|Service find($id, $lockMode = null, $lockVersion = null)
 * @method null|Service findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]    findAll()
 * @method Service[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
interface ServiceStoreInterface
{
    public function save(Service $entity, bool $flush = false): void;

    public function remove(Service $entity, bool $flush = false): void;

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): ServiceEnvironment|null;

    public function get(Uuid $id): Service;

    /** @return Service[] */
    public function getAll(): array;

    /** @return Service[] */
    public function getAllByUserMemberOfBoard(User $user): array;
}
