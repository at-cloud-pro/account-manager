<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Query;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;

final class ListExternalServicesQuery
{
    private ExternalServiceRepository $externalServiceRepository;

    public function __construct(ExternalServiceRepository $externalServiceRepository)
    {
        $this->externalServiceRepository = $externalServiceRepository;
    }

    /** @return ExternalService[] */
    public function __invoke(User $user): array
    {
        if ($user->hasRole(UserRole::Administrator)) {
            return $this->externalServiceRepository->findAll();
        }

        return $this->externalServiceRepository->findByUserMemberOfBoard($user);
    }
}
