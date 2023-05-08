<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Query;

use App\ServiceManager\Application\Query\ListServicesQuery;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Query\ListServicesQuery
 */
final class ListExternalServicesQueryTest extends TestCase
{
    public function testListExternalServicesQueryForAdmin(): void
    {
        $repositoryMock = $this->createMock(ServiceStoreInterface::class);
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

        $query = new ListServicesQuery($repositoryMock);
        $result = $query($userMock);
    }

    public function testListExternalServicesQueryForNonAdmin(): void
    {
        // Create a mock ServiceRepository
        $repositoryMock = $this->createMock(ServiceStoreInterface::class);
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

        $query = new ListServicesQuery($repositoryMock);
        $result = $query($userMock);
    }
}
