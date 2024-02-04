<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Store;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Symfony\Component\Uid\Uuid;

/**
 * @method null|Service find($id, $lockMode = null, $lockVersion = null)
 * @method null|Service findOneBy(array $criteria, array $orderBy = null)
 * @method Service[]    findAll()
 * @method Service[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
interface ServiceRoleStoreInterface
{
    public function get(Uuid $id): ServiceRole;

    public function remove(ServiceRole $role): void;
}
