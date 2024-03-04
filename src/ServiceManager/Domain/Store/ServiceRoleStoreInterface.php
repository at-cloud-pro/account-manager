<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Store;

use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Symfony\Component\Uid\Uuid;

interface ServiceRoleStoreInterface
{
    public function get(Uuid $id): ServiceRole;

    public function save(ServiceRole $role): void;

    public function remove(ServiceRole $role): void;
}
