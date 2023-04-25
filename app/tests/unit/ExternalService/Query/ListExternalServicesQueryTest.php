<?php

declare(strict_types=1);

namespace App\Tests\unit\ExternalService\Query;

use App\ExternalService\Application\Query\ListExternalServicesQuery;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\ExternalService\Application\Query\ListExternalServicesQuery
 */
final class ListExternalServicesQueryTest extends TestCase
{
    public function testListExternalServicesQueryForAdmin(): void
    {
        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);
        $repositoryMock
            ->expects($this->once())
            ->method('getAll')
        ;

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('hasRole')
            ->with(UserRole::Administrator)
            ->willReturn(true)
        ;

        $query = new ListExternalServicesQuery($repositoryMock);
        $result = $query($userMock);
    }

    public function testListExternalServicesQueryForNonAdmin(): void
    {
        // Create a mock ExternalServiceRepository
        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);
        $repositoryMock
            ->expects($this->once())
            ->method('getAllByUserMemberOfBoard')
        ;

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('hasRole')
            ->with(UserRole::Administrator)
            ->willReturn(false)
        ;

        $query = new ListExternalServicesQuery($repositoryMock);
        $result = $query($userMock);
    }
}
