<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Query;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;

final readonly class ListExternalServicesQuery
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $serviceStore)
    {
        $this->externalServiceStore = $serviceStore;
    }

    /** @return ExternalService[] */
    public function __invoke(User $user): array
    {
        if ($user->hasRole(UserRole::Administrator)) {
            return $this->externalServiceStore->getAll();
        }

        return $this->externalServiceStore->getAllByUserMemberOfBoard($user);
    }
}
