<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Query;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;

final readonly class ListServicesQuery
{
    private ServiceStoreInterface $serviceStore;

    public function __construct(ServiceStoreInterface $serviceStore)
    {
        $this->serviceStore = $serviceStore;
    }

    /** @return Service[] */
    public function __invoke(User $user): array
    {
        if ($user->hasRole(UserRole::Administrator)) {
            return $this->serviceStore->getAll();
        }

        return $this->serviceStore->getAllByUserMemberOfBoard($user);
    }
}
