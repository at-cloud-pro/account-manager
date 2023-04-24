<?php

declare(strict_types=1);

namespace App\ExternalService\Domain\Store;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Uid\Uuid;

/**
 * @method null|ExternalService find($id, $lockMode = null, $lockVersion = null)
 * @method null|ExternalService findOneBy(array $criteria, array $orderBy = null)
 * @method ExternalService[]    findAll()
 * @method ExternalService[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
interface ExternalServiceStoreInterface
{
    public function save(ExternalService $entity, bool $flush = false): void;

    public function remove(ExternalService $entity, bool $flush = false): void;

    public function findOneByCanonicalNameAndEnvironmentName(string $canonicalName, string $environmentName): ExternalServiceEnvironment|null;

    public function get(Uuid $id): ExternalService;

    /** @return ExternalService[] */
    public function getAll(): array;

    /** @return ExternalService[] */
    public function getAllByUserMemberOfBoard(User $user): array;
}
